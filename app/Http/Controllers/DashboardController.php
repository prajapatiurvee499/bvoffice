<?php

namespace App\Http\Controllers;

use App\Support\Modules;
use App\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function t(string $n)
    {
        return Tenant::scope(DB::table($n)->whereNull('deleted_at'));
    }

    public function index(Request $req)
    {
        $u = auth()->user();
        $days = in_array((int) $req->days, [7, 14, 30, 90], true) ? (int) $req->days : 30;
        $today = now()->toDateString();
        $open = ['Won', 'Lost'];

        $kpis = array_values(array_filter([
            ['hrm', 'Active employees', number_format($this->t('employees')->where('status', 'Active')->count()), 'users', 'employees'],
            ['hrm', 'Attendance today', number_format($this->t('attendance')->whereDate('date', $today)->where('status', 'Present')->count()), 'clock', 'attendance'],
            ['hrm', 'Pending leave', number_format($this->t('leave_requests')->where('status', 'Pending')->count()), 'calendar', 'leave_requests'],
            ['crm', 'Open leads', number_format($this->t('leads')->whereNotIn('status', $open)->count()), 'target', 'leads'],
            ['crm', 'Pipeline value', config('bvinfy.currency') . number_format($this->t('opportunities')->whereNotIn('stage', $open)->sum('value')), 'chart', 'opportunities'],
            ['erp', 'Unpaid invoices', number_format($this->t('invoices')->whereIn('status', ['Issued', 'Partially Paid', 'Overdue'])->count()), 'file', 'invoices'],
            ['erp', 'Low-stock items', number_format($this->t('products')->whereColumn('stock', '<=', 'reorder_level')->count()), 'box', 'products'],
            ['home', 'Pending approvals', number_format($this->t('approvals')->where('status', 'Pending')->count()), 'check', 'approvals'],
        ], fn ($k) => $k[0] === 'home' || $u->canGroup($k[0])));

        // Charts
        $leadStatus = $this->t('leads')->select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');
        $att = $this->t('attendance')->where('status', 'Present')->whereDate('date', '>=', now()->subDays($days)->toDateString())
            ->select('date', DB::raw('count(*) as c'))->groupBy('date')->orderBy('date')->pluck('c', 'date');
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $inv = $this->t('invoices')->whereIn('status', ['Paid', 'Partially Paid', 'Issued'])->get(['issue_date', 'amount']);
        $exp = $this->t('expenses')->whereIn('status', ['Approved', 'Paid'])->get(['spent_on', 'amount']);
        $sumBy = fn ($rows, $col, $m) => round($rows->filter(fn ($r) => $r->$col && Carbon::parse($r->$col)->format('Y-m') === $m->format('Y-m'))->sum('amount'));

        $charts = [
            'leads' => ['labels' => $leadStatus->keys(), 'data' => $leadStatus->values()],
            'att'   => ['labels' => $att->keys()->map(fn ($d) => Carbon::parse($d)->format('d M')), 'data' => $att->values()],
            'money' => [
                'labels'  => $months->map(fn ($m) => $m->format('M')),
                'revenue' => $months->map(fn ($m) => $sumBy($inv, 'issue_date', $m)),
                'expense' => $months->map(fn ($m) => $sumBy($exp, 'spent_on', $m)),
            ],
        ];

        $employees = max(1, $this->t('employees')->where('status', 'Active')->count());
        $presentToday = $this->t('attendance')->whereDate('date', $today)->where('status', 'Present')->count();
        $totalLeads = max(1, $this->t('leads')->count());
        $wonLeads = $this->t('leads')->where('status', 'Won')->count();
        $rings = [
            ['Attendance today', min(100, (int) round($presentToday / $employees * 100))],
            ['Lead conversion', (int) round($wonLeads / $totalLeads * 100)],
        ];

        $tasks = $this->t('tasks')->where('status', '!=', 'Done')->orderBy('due_date')->limit(5)->get();
        $approvals = $this->t('approvals')->where('status', 'Pending')->orderByDesc('id')->limit(5)->get();
        $followups = $u->canGroup('crm') ? $this->t('leads')->whereNotIn('status', $open)->whereDate('next_followup', '<', $today)->orderBy('next_followup')->limit(5)->get() : collect();

        return view('dashboard.index', compact('kpis', 'charts', 'rings', 'tasks', 'approvals', 'followups', 'days'));
    }

    public function search(Request $req)
    {
        $q = trim((string) $req->q);
        $hits = [];
        if (mb_strlen($q) >= 2) {
            foreach (Modules::all() as $key => $r) {
                if (!Modules::allowed($r)) continue;
                $cols = array_keys(array_filter(Modules::visible($r), fn ($f) => in_array($f['type'], ['text', 'email'], true)));
                if (!$cols) continue;
                $rows = $this->t($key)->where(function ($w) use ($cols, $q) {
                    foreach ($cols as $c) $w->orWhere($c, 'like', "%{$q}%");
                })->limit(5)->get();
                if ($rows->count()) {
                    $label = $cols[0];
                    $hits[] = ['r' => $r, 'rows' => $rows, 'label' => $label];
                }
            }
        }
        return view('dashboard.search', compact('q', 'hits'));
    }

    public function reports()
    {
        $u = auth()->user();
        $sets = [];
        if ($u->canGroup('hrm')) {
            $sets[] = ['Headcount by department', 'employees', $this->t('employees')->select('department as k', DB::raw('count(*) as v'))->groupBy('department')->orderByDesc('v')->get(), false];
            $sets[] = ['Leave requests by status', 'leave_requests', $this->t('leave_requests')->select('status as k', DB::raw('count(*) as v'))->groupBy('status')->get(), false];
        }
        if ($u->canGroup('crm')) {
            $sets[] = ['Leads by source', 'leads', $this->t('leads')->select('source as k', DB::raw('count(*) as v'))->groupBy('source')->orderByDesc('v')->get(), false];
            $sets[] = ['Opportunity value by stage', 'opportunities', $this->t('opportunities')->select('stage as k', DB::raw('sum(value) as v'))->groupBy('stage')->get(), true];
        }
        if ($u->canGroup('erp')) {
            $sets[] = ['Invoices by status', 'invoices', $this->t('invoices')->select('status as k', DB::raw('sum(amount) as v'))->groupBy('status')->get(), true];
            $sets[] = ['Expenses by category', 'expenses', $this->t('expenses')->select('category as k', DB::raw('sum(amount) as v'))->groupBy('category')->orderByDesc('v')->get(), true];
        }
        return view('dashboard.reports', compact('sets'));
    }
}
