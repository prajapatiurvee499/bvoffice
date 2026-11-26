@extends('layouts.app')
@section('title', $r['title'])
@section('content')
@php $cols = \App\Support\Modules::listCols($r); $ro = auth()->user()->readOnly(); @endphp
@include('partials.head', ['title' => $r['title'], 'crumb' => config('bvinfy.groups.' . $r['group'] . '.title')])
<div class="pagehead"><h1>{{ $r['title'] }}</h1>
  <span style="display:flex;gap:10px">
    <a class="btn" href="{{ route('res.export', $r['key']) }}"><x-icon name="download"/> Export CSV</a>
    @unless($ro)<a class="btn btn-primary" href="{{ route('res.create', $r['key']) }}"><x-icon name="plus"/> Add new</a>@endunless
  </span>
</div>
<div class="card">
  <form class="toolbar" method="get">
    <input name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($r['title']) }}…" style="min-width:240px">
    @if(isset($r['fields']['status']))
      <select name="status"><option value="">All statuses</option>
        @foreach($r['fields']['status']['opts'] as $o)<option {{ request('status') === $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
      </select>
    @endif
    <button class="btn" type="submit"><x-icon name="search"/> Filter</button>
    @if(request()->hasAny(['q', 'status']))<a class="btn" href="{{ route('res.index', $r['key']) }}">Reset</a>@endif
  </form>
  <div class="tw"><table>
    <thead><tr>@foreach($cols as $f)<th>{{ $f['label'] }}</th>@endforeach<th></th></tr></thead>
    <tbody>
    @forelse($rows as $row)
      <tr>
        @foreach($cols as $f)<td>{!! \App\Support\Modules::cell($f, $row->{$f['name']}) !!}</td>@endforeach
        <td class="act">
          <a class="btn btn-sm" href="{{ route('res.show', [$r['key'], $row->id]) }}" title="View"><x-icon name="eye" style="width:15px;height:15px"/></a>
          @if($r['key'] === 'payroll')<a class="btn btn-sm" href="{{ route('payroll.slip', $row->id) }}" title="Download salary slip"><x-icon name="download" style="width:15px;height:15px"/></a>@endif
          @unless($ro)
            <a class="btn btn-sm" href="{{ route('res.edit', [$r['key'], $row->id]) }}" title="Edit"><x-icon name="edit" style="width:15px;height:15px"/></a>
            <form method="post" action="{{ route('res.destroy', [$r['key'], $row->id]) }}" data-confirm="Archive this record?">@csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" title="Archive"><x-icon name="trash" style="width:15px;height:15px"/></button></form>
          @endunless
        </td>
      </tr>
    @empty
      <tr><td colspan="{{ count($cols) + 1 }}" class="empty">No records found.</td></tr>
    @endforelse
    </tbody></table></div>
  @include('partials.pager', ['rows' => $rows])
</div>
@endsection
