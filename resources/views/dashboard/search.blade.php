@extends('layouts.app')
@section('title', 'Search')
@section('content')
@include('partials.head', ['title' => 'Search'])
<div class="pagehead"><h1>Global search</h1></div>
<form class="card toolbar" method="get" action="{{ route('search') }}" style="border-bottom:0"><input name="q" value="{{ $q }}" placeholder="Employees, leads, invoices, suppliers…" style="flex:1;min-width:220px" autofocus><button class="btn btn-primary">Search</button></form>
@if($q !== '' && !count($hits))<div class="card empty">No permitted records match “{{ $q }}”.</div>@endif
@foreach($hits as $h)
  <div class="card"><div class="hd">{{ $h['r']['title'] }}</div>
    @foreach($h['rows'] as $row)<div class="list-item"><span>{{ $row->{$h['label']} }}</span><a class="btn btn-sm" href="{{ route('res.show', [$h['r']['key'], $row->id]) }}">Open</a></div>@endforeach
  </div>
@endforeach
@endsection
