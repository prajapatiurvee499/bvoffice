@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
  $all = \App\Support\Modules::all();
  $quick = [['employees', 'Employee directory', 'Profiles, departments and documents'], ['leads', 'Lead pipeline', 'Capture and follow up enquiries'],
            ['invoices', 'Invoices & billing', 'Track issued, paid and overdue bills'], ['products', 'Inventory', 'Stock levels and reorder alerts'],
            ['leave_requests', 'Leave requests', 'Apply, approve and track balances']];
  $quick = array_filter($quick, fn ($q) => \App\Support\Modules::allowed($all[$q[0]]));
@endphp
@include('partials.head', ['title' => 'Dashboard'])
<div class="pagehead"><h1>Dashboard</h1><a class="btn" href="{{ route('reports') }}"><x-icon name="chart"/> Reports</a></div>

<div class="card">
  <div class="company">
    @php $co = \App\Support\Tenant::company(); @endphp
    @if($co && $co->logo)<img class="logo logo-img" src="{{ asset($co->logo) }}" alt="{{ $co->name }} logo">@else<span class="logo">{{ $co ? $co->initial() : 'O' }}</span>@endif
    <div class="grow"><b>{{ $co ? $co->name : (auth()->user()->isPlatformAdmin() ? 'All companies' : 'OfficeManager') }}</b><br><span class="muted">Financial year 2026–27 · Signed in as {{ auth()->user()->role }}</span></div>
    @unless(auth()->user()->readOnly())<a class="btn btn-primary" href="{{ route('res.create', 'tasks') }}"><x-icon name="plus"/> New task</a>@endunless
  </div>
  <div class="chips">
    <span class="muted" style="align-self:center;font-weight:600">Date range</span>
    @foreach([7, 14, 30, 90] as $d)<a href="?days={{ $d }}" class="{{ $days === $d ? 'on' : '' }}">Last {{ $d }} days</a>@endforeach
  </div>
</div>

<div class="grid g4" style="margin-bottom:18px">
  @foreach($kpis as [$g, $label, $val, $icon, $res])
    <a class="card kpi" href="{{ route('res.index', $res) }}"><span class="ic"><x-icon :name="$icon"/></span><span><small>{{ $label }}</small><strong>{{ $val }}</strong></span></a>
  @endforeach
</div>

<div class="grid g2">
  <div class="card">
    <div class="hd">Essentials</div>
    @foreach($quick as [$k, $t, $s])
      <div class="row"><span class="ric"><x-icon :name="$all[$k]['icon']"/></span><div class="grow"><b>{{ $t }}</b><span class="s">{{ $s }}</span></div>
        <a class="btn btn-sm" href="{{ route('res.index', $k) }}">Manage</a></div>
    @endforeach
  </div>
  <div class="card">
    <div class="hd">Performance <a class="btn btn-sm" href="{{ route('reports') }}">View reports</a></div>
    <div class="ring">
      @foreach($rings as [$label, $pct])
        <div class="it">
          <svg viewBox="0 0 90 90"><circle cx="45" cy="45" r="36" fill="none" stroke="#DCE5FF" stroke-width="9"/>
            <circle cx="45" cy="45" r="36" fill="none" stroke="#3555D6" stroke-width="9" stroke-linecap="round" stroke-dasharray="{{ round($pct * 2.262, 1) }} 226.2"/></svg>
          <div><small>{{ $label }}</small><span class="num">{{ $pct }}%</span></div>
        </div>
      @endforeach
    </div>
    <div class="chart-box" style="height:170px;padding-top:6px"><canvas id="cAtt"></canvas></div>
  </div>
</div>

<div class="grid g2">
  <div class="card"><div class="hd">Revenue vs expenses</div><div class="chart-box"><canvas id="cMoney"></canvas></div></div>
  <div class="card"><div class="hd">Leads by status</div><div class="chart-box"><canvas id="cLeads"></canvas></div></div>
</div>

<div class="grid g3">
  <div class="card"><div class="hd">Tasks due</div>
    @forelse($tasks as $t)<div class="list-item"><span>{{ $t->title }}<br><small class="muted">{{ $t->assignee }} · {{ $t->due_date ? \Illuminate\Support\Carbon::parse($t->due_date)->format('d M') : 'No date' }}</small></span><span class="badge {{ \App\Support\Modules::badge($t->priority) }}">{{ $t->priority }}</span></div>
    @empty<div class="empty">Nothing due. 🎉</div>@endforelse
  </div>
  <div class="card"><div class="hd">Pending approvals</div>
    @forelse($approvals as $a)<div class="list-item"><span>{{ $a->subject }}<br><small class="muted">{{ $a->type }} · {{ $a->requested_by }}</small></span><a class="btn btn-sm" href="{{ route('res.edit', ['approvals', $a->id]) }}">Review</a></div>
    @empty<div class="empty">No pending approvals.</div>@endforelse
  </div>
  <div class="card"><div class="hd">Overdue follow-ups</div>
    @forelse($followups as $l)<div class="list-item"><span>{{ $l->name }}<br><small class="muted">{{ $l->company }} · due {{ \Illuminate\Support\Carbon::parse($l->next_followup)->format('d M') }}</small></span><span class="badge bad">Overdue</span></div>
    @empty<div class="empty">All follow-ups are on track.</div>@endforelse
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const C = @json($charts);
const pal = ['#3555D6', '#7C9BFA', '#B6CCFE', '#14224A', '#5B6A91', '#9DB6F6'];
Chart.defaults.font.family = 'Inter, system-ui, sans-serif'; Chart.defaults.color = '#5B6A91';
new Chart(document.getElementById('cMoney'), {type: 'bar', data: {labels: C.money.labels, datasets: [
  {label: 'Revenue', data: C.money.revenue, backgroundColor: '#3555D6', borderRadius: 8},
  {label: 'Expenses', data: C.money.expense, backgroundColor: '#B6CCFE', borderRadius: 8}]},
  options: {maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}, scales: {y: {grid: {color: '#E2EAFC'}}, x: {grid: {display: false}}}}});
new Chart(document.getElementById('cLeads'), {type: 'doughnut', data: {labels: C.leads.labels, datasets: [{data: C.leads.data, backgroundColor: pal, borderWidth: 2}]},
  options: {maintainAspectRatio: false, cutout: '62%', plugins: {legend: {position: 'right'}}}});
new Chart(document.getElementById('cAtt'), {type: 'line', data: {labels: C.att.labels, datasets: [{label: 'Present', data: C.att.data, borderColor: '#3555D6', backgroundColor: '#B6CCFE55', fill: true, tension: .35, pointRadius: 2}]},
  options: {maintainAspectRatio: false, plugins: {legend: {display: false}}, scales: {y: {grid: {color: '#E2EAFC'}}, x: {grid: {display: false}}}}});
</script>
@endpush
