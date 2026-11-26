@extends('layouts.app')
@section('title', 'Audit log')
@section('content')
@include('partials.head', ['title' => 'Audit log', 'crumb' => 'Admin'])
<div class="pagehead"><h1>Audit log</h1></div>
<div class="card"><div class="tw"><table>
  <thead><tr><th>When</th><th>User</th><th>Action</th><th>Module</th><th>Detail</th><th>IP</th></tr></thead><tbody>
  @forelse($logs as $l)<tr><td>{{ $l->created_at->format('d M Y H:i') }}</td><td>{{ $l->user_name }}</td><td><span class="badge info">{{ $l->action }}</span></td><td>{{ $l->resource }}</td><td>{{ $l->summary }}</td><td class="muted">{{ $l->ip }}</td></tr>
  @empty<tr><td colspan="6" class="empty">No activity yet.</td></tr>@endforelse</tbody></table></div>
  @include('partials.pager', ['rows' => $logs])
</div>
@endsection
