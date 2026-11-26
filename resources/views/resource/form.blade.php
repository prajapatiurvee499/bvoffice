@extends('layouts.app')
@section('title', ($row ? 'Edit ' : 'New ') . $r['title'])
@section('content')
@include('partials.head', ['title' => $row ? 'Edit' : 'Add new', 'crumb' => $r['title']])
<div class="pagehead"><h1>{{ $row ? 'Edit' : 'Add' }} · {{ $r['title'] }}</h1></div>
@if($errors->any())<div class="alert err">Please fix the highlighted fields.</div>@endif
<form class="card" method="post" action="{{ $row ? route('res.update', [$r['key'], $row->id]) : route('res.store', $r['key']) }}">
  @csrf @if($row) @method('PUT') @endif
  <div class="formgrid">
    @foreach(\App\Support\Modules::visible($r) as $n => $f)
      @php $val = old($n, $row->{$n} ?? ''); @endphp
      <div class="field {{ $f['type'] === 'textarea' ? 'full' : '' }}">
        <label for="f_{{ $n }}">{{ $f['label'] }} @if(str_contains($f['flags'], 'r'))<i>*</i>@endif</label>
        @if($f['type'] === 'textarea')
          <textarea id="f_{{ $n }}" name="{{ $n }}" rows="3">{{ $val }}</textarea>
        @elseif(in_array($f['type'], ['select', 'ref']))
          <select id="f_{{ $n }}" name="{{ $n }}"><option value="">— Select —</option>
            @foreach(\App\Support\Modules::options($f) as $o)<option value="{{ $o }}" {{ (string) $val === (string) $o ? 'selected' : '' }}>{{ $o }}</option>@endforeach
          </select>
        @else
          <input id="f_{{ $n }}" name="{{ $n }}" value="{{ $val }}"
            type="{{ ['email' => 'email', 'date' => 'date', 'number' => 'number', 'money' => 'number'][$f['type']] ?? 'text' }}"
            @if(in_array($f['type'], ['number', 'money'])) step="0.01" @endif>
        @endif
        @error($n)<div class="err">{{ $message }}</div>@enderror
      </div>
    @endforeach
  </div>
  <div class="formfoot">
    <button class="btn btn-primary" type="submit">{{ $row ? 'Save changes' : 'Create' }}</button>
    <a class="btn" href="{{ route('res.index', $r['key']) }}">Cancel</a>
  </div>
</form>
@endsection
