<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Inquiry;
use App\Models\User;
use App\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /** A company admin may only manage users of their own company. */
    private function sameCompany(User $user): void
    {
        $me = auth()->user();
        if (!$me->isPlatformAdmin()) {
            abort_unless((int) $user->company_id === (int) $me->company_id, 404);
        }
    }

    private function userRules(?User $existing): array
    {
        $rules = [
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', $existing ? Rule::unique('users', 'email')->ignore($existing->id) : 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(config('bvinfy.roles')))],
            'phone' => 'nullable|string|max:40',
            'password' => $existing ? 'nullable|string|min:8' : 'required|string|min:8',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'company_address' => 'nullable|string|max:255',
            'company_gstin' => 'nullable|string|max:60',
        ];
        // Only the platform admin chooses the company; every role except Super Admin must belong to one.
        if (auth()->user()->isPlatformAdmin()) {
            $rules['company_name'] = ['required_unless:role,Super Admin', 'nullable', 'string', 'max:160'];
        }
        return $rules;
    }

    /**
     * Finds (or creates) the company typed in the form, applies the optional logo / address / GSTIN,
     * and returns its id. Returns null for a platform admin (a Super Admin without a company).
     */
    private function resolveCompany(Request $r, ?User $user = null): ?int
    {
        $me = auth()->user();

        if ($me->isPlatformAdmin()) {
            if ($user && $user->id === $me->id) {
                return $user->company_id; // never change your own company
            }
            $name = trim((string) $r->input('company_name'));
            if ($name === '') {
                return null;
            }
            $company = Company::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first() ?? new Company(['name' => $name]);
        } else {
            $company = Company::find($me->company_id);
            if (!$company) {
                return null;
            }
        }

        if ($r->filled('company_address')) {
            $company->address = trim($r->input('company_address'));
        }
        if ($r->filled('company_gstin')) {
            $company->gstin = trim($r->input('company_gstin'));
        }
        if ($file = $r->file('company_logo')) {
            $this->deleteLogo($company);
            $company->logo = $this->storeLogo($file);
        }
        $company->save();

        return $company->id;
    }

    private function storeLogo(UploadedFile $file): string
    {
        $dir = public_path('uploads/logos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = Str::random(24) . '.' . strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $file->move($dir, $name);
        return 'uploads/logos/' . $name;
    }

    private function deleteLogo(Company $company): void
    {
        if ($company->logo && str_starts_with($company->logo, 'uploads/logos/') && is_file(public_path($company->logo))) {
            @unlink(public_path($company->logo));
        }
    }

    public function users()
    {
        $q = User::with('company')->orderBy('name');
        if (($id = Tenant::id()) !== null) {
            $q->where('company_id', $id);
        }
        return view('admin.users', ['users' => $q->paginate(15)]);
    }

    public function create()
    {
        return view('admin.user-form', ['u' => null]);
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->userRules(null));
        $data = Arr::only($d, ['name', 'email', 'role', 'phone', 'password']);
        $data['company_id'] = $this->resolveCompany($r);
        $data['active'] = $r->boolean('active', true);
        $u = User::create($data);
        AuditLog::log('create', 'users', $u->id, 'Created user ' . $u->email . ' (' . $u->role . ')');
        return redirect()->route('admin.users')->with('ok', 'User created.');
    }

    public function edit(User $user)
    {
        $this->sameCompany($user);
        return view('admin.user-form', ['u' => $user->load('company')]);
    }

    public function update(Request $r, User $user)
    {
        $this->sameCompany($user);
        $d = $r->validate($this->userRules($user));
        $data = Arr::only($d, ['name', 'email', 'role', 'phone']);
        if (!empty($d['password'])) {
            $data['password'] = $d['password'];
        }
        $data['active'] = $r->boolean('active');
        if ($user->id === auth()->id()) { $data['active'] = true; $data['role'] = $user->role; } // never lock yourself out
        $data['company_id'] = $this->resolveCompany($r, $user);
        $user->update($data);
        AuditLog::log('update', 'users', $user->id, 'Updated user ' . $user->email);
        return redirect()->route('admin.users')->with('ok', 'User updated.');
    }

    public function destroy(User $user)
    {
        $this->sameCompany($user);
        abort_if($user->id === auth()->id(), 422, 'You cannot delete your own account.');
        AuditLog::log('delete', 'users', $user->id, 'Deleted user ' . $user->email);
        $user->delete();
        return redirect()->route('admin.users')->with('ok', 'User deleted.');
    }

    public function audit()
    {
        $q = AuditLog::orderByDesc('id');
        if (($id = Tenant::id()) !== null) {
            $q->where('company_id', $id);
        }
        return view('admin.audit', ['logs' => $q->paginate(20)]);
    }

    public function roles()
    {
        return view('admin.roles');
    }

    /** Platform admin: choose which company's data to look at ("All companies" = no filter). */
    public function switchCompany(Request $r)
    {
        $id = (int) $r->input('company_id');
        if ($id > 0 && Company::whereKey($id)->exists()) {
            session(['company_id' => $id]);
        } else {
            session()->forget('company_id');
        }
        return redirect()->route('dashboard');
    }

    // ───────── Website enquiries (platform admin) ─────────

    public function inquiries()
    {
        return view('admin.inquiries', ['rows' => Inquiry::orderByDesc('id')->paginate(15)]);
    }

    public function inquiryUpdate(Request $r, Inquiry $inquiry)
    {
        $d = $r->validate(['status' => ['required', Rule::in(Inquiry::STATUSES)]]);
        $inquiry->update($d);
        AuditLog::log('update', 'inquiries', $inquiry->id, 'Inquiry from ' . $inquiry->email . ' marked ' . $d['status']);
        return redirect()->route('admin.inquiries')->with('ok', 'Inquiry updated.');
    }

    public function inquiryDestroy(Inquiry $inquiry)
    {
        AuditLog::log('delete', 'inquiries', $inquiry->id, 'Deleted inquiry from ' . $inquiry->email);
        $inquiry->delete();
        return redirect()->route('admin.inquiries')->with('ok', 'Inquiry deleted.');
    }
}
