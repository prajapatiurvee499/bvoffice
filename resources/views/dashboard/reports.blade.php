@extends('layouts.app')
@section('title', 'Reports')
@section('content')
@include('partials.head', ['title' => 'Reports & analytics'])
<div class="pagehead"><h1>Reports &amp; analytics</h1></div>
@if(!count($sets))<div class="card empty">No reports are available for your role.</div>@endif
<div class="grid g2">
@foreach($sets as [$title, $res, $rows, $money])
  <div class="card"><div class="hd">{{ $title }} <a class="btn btn-sm" href="{{ route('res.export', $res) }}"><x-icon name="download" style="width:15px;height:15px"/> CSV</a></div>
    <div class="tw"><table><thead><tr><th>Group</th><th style="text-align:right">{{ $money ? 'Value' : 'Count' }}</th></tr></thead><tbody>
      @forelse($rows as $r)<tr><td>{{ $r->k ?: '—' }}</td><td style="text-align:right;font-weight:600">{{ $money ? \App\Support\Modules::money($r->v) : $r->v }}</td></tr>
      @empty<tr><td colspan="2" class="empty">No data yet.</td></tr>@endforelse
    </tbody></table></div>
  </div>
@endforeach
</div>
@endsection
