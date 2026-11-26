<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Record;
use App\Support\Modules;
use App\Support\Payslip;
use App\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResourceController extends Controller
{
    private function res(string $key): array
    {
        $r = Modules::get($key);
        abort_unless(Modules::allowed($r), 403, 'You do not have access to this module.');
        return $r;
    }

    private function write(): void
    {
        abort_if(auth()->user()->readOnly(), 403, 'Read-only role: changes are not permitted.');
    }

    private function rules(array $r): array
    {
        $out = [];
        foreach (Modules::visible($r) as $n => $f) {
            $base = str_contains($f['flags'], 'r') ? 'required' : 'nullable';

            $out[$n] = match ($f['type']) {
                'email'           => [$base, 'email', 'max:160'],
                'number', 'money' => [$base, 'numeric'],
                'date'            => [$base, 'date'],
                'select'          => [$base, Rule::in($f['opts'])],
                default           => [$base, 'string', 'max:2000'],
            };
        }
        return $out;
    }

    private function title(array $r, $row): string
    {
        $first = array_key_first($r['fields']);
        foreach (['name', 'title', 'full_name', 'number', 'subject', 'company'] as $c) {
            if (isset($r['fields'][$c])) { $first = $c; break; }
        }
        return ($row->{$first} ?? '#' . $row->id);
    }

    public function index(Request $req, string $key)
    {
        $r = $this->res($key);
        $q = Record::of($key)->newQuery();
        if ($s = trim((string) $req->q)) {
            $q->where(function ($w) use ($r, $s) {
                foreach ($r['fields'] as $n => $f) {
                    if (in_array($f['type'], ['text', 'email', 'textarea'], true) && !str_contains($f['flags'], 'x')) {
                        $w->orWhere($n, 'like', "%{$s}%");
                    }
                }
            });
        }
        if ($req->filled('status') && isset($r['fields']['status'])) {
            $q->where('status', $req->status);
        }
        $rows = $q->orderByDesc('id')->paginate(10)->withQueryString();
        return view('resource.index', compact('r', 'rows'));
    }

    private function needCompany(string $key)
    {
        if (Tenant::id()) {
            return null;
        }
        $msg = auth()->user()->isPlatformAdmin()
            ? 'Select a company from the Company drop-down first, then add records.'
            : 'Your account is not linked to a company. Please ask the administrator.';
        return redirect()->route('res.index', $key)->with('err', $msg);
    }

    public function create(string $key)
    {
        $r = $this->res($key);
        $this->write();
        if ($stop = $this->needCompany($key)) {
            return $stop;
        }
        return view('resource.form', ['r' => $r, 'row' => null]);
    }

    public function store(Request $req, string $key)
    {
        $r = $this->res($key);
        $this->write();
        if ($stop = $this->needCompany($key)) {
            return $stop;
        }
        $data = $req->validate($this->rules($r));
        if ($key === 'payroll') {
            $data = Payslip::totals($data);
        }
        $m = Record::of($key)->fill($data);
        $m->save();
        AuditLog::log('create', $key, $m->id, 'Created ' . $this->title($r, $m));
        return redirect()->route('res.index', $key)->with('ok', $r['title'] . ': record created.');
    }

    public function show(string $key, int $id)
    {
        $r = $this->res($key);
        $row = Record::of($key)->newQuery()->findOrFail($id);
        return view('resource.show', compact('r', 'row'));
    }

    public function edit(string $key, int $id)
    {
        $r = $this->res($key);
        $this->write();
        return view('resource.form', ['r' => $r, 'row' => Record::of($key)->newQuery()->findOrFail($id)]);
    }

    public function update(Request $req, string $key, int $id)
    {
        $r = $this->res($key);
        $this->write();
        $m = Record::of($key)->newQuery()->findOrFail($id);
        $data = $req->validate($this->rules($r));
        if ($key === 'payroll') {
            $data = Payslip::totals($data);
        }
        $m->fill($data)->save();
        AuditLog::log('update', $key, $m->id, 'Updated ' . $this->title($r, $m));
        return redirect()->route('res.index', $key)->with('ok', 'Record updated.');
    }

    public function destroy(string $key, int $id)
    {
        $r = $this->res($key);
        $this->write();
        $m = Record::of($key)->newQuery()->findOrFail($id);
        AuditLog::log('archive', $key, $m->id, 'Archived ' . $this->title($r, $m));
        $m->delete(); 
        return redirect()->route('res.index', $key)->with('ok', 'Record archived.');
    }

    public function export(string $key)
    {
        $r = $this->res($key);
        $cols = Modules::visible($r);
        AuditLog::log('export', $key, null, 'Exported CSV');
        return response()->streamDownload(function () use ($key, $cols) {
            $out = fopen('php://output', 'w');
            fputcsv($out, array_map(fn ($f) => $f['label'], $cols));
            Record::of($key)->newQuery()->orderBy('id')->chunk(500, function ($chunk) use ($out, $cols) {
                foreach ($chunk as $row) {
                    fputcsv($out, array_map(fn ($f) => $row->{$f['name']}, $cols));
                }
            });
            fclose($out);
        }, $key . '-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}