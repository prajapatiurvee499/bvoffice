@extends('layouts.app')
@section('title', $r['title'])
@section('content')
@include('partials.head', ['title' => 'Details', 'crumb' => $r['title']])
<div class="pagehead"><h1>{{ $r['title'] }} · #{{ $row->id }}</h1>
  <span style="display:flex;gap:10px"><a class="btn" href="{{ route('res.index', $r['key']) }}">← Back</a>
  @if($r['key'] === 'payroll')<a class="btn" href="{{ route('payroll.slip', $row->id) }}"><x-icon name="download"/> Salary slip</a>@endif
  @unless(auth()->user()->readOnly())<a class="btn btn-primary" href="{{ route('res.edit', [$r['key'], $row->id]) }}"><x-icon name="edit"/> Edit</a>@endunless</span>
</div>
<div class="card"><div class="hd">Record details</div>
  <dl class="kv">
    @foreach(\App\Support\Modules::visible($r) as $n => $f)<dt>{{ $f['label'] }}</dt><dd>{!! \App\Support\Modules::cell($f, $row->{$n}) !!}</dd>@endforeach
    <dt>Created</dt><dd>{{ $row->created_at?->format('d M Y, H:i') }}</dd>
    <dt>Last updated</dt><dd>{{ $row->updated_at?->format('d M Y, H:i') }}</dd>
  </dl>
</div>
@endsection
