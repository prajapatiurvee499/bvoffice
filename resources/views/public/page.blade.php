@extends('layouts.public')
@use('App\Support\Site')
@php
  $P = Site::get('pages');
  $cfg = $P[$page];
  $titles = ['about' => 'About', 'features' => 'Features', 'solutions' => 'Solutions', 'privacy' => $P['privacy']['title'], 'terms' => $P['terms']['title']];
@endphp
@section('title', $titles[$page])
@section('content')
@if($page === 'features')
  @include('partials.pagehero', ['eyebrow' => $cfg['eyebrow'], 'title' => $cfg['title'], 'sub' => $cfg['sub']])
  <section class="sect" style="padding-top:20px">@include('partials.module-tabs')</section>
  <section class="sect center" style="padding-top:0"><h2>{{ $cfg['shared_title'] }}</h2><p class="sub">{{ $cfg['shared_sub'] }}</p>
    <div class="fgrid" style="text-align:left">@foreach(Site::get('features', []) as $i => $f)<div class="card fcard reveal d{{ $i % 3 + 1 }}"><div class="ic"><x-icon :name="$f['icon']"/></div><h3>{{ $f['title'] }}</h3><p>{{ $f['text'] }}</p></div>@endforeach</div></section>
@elseif($page === 'solutions')
  @include('partials.pagehero', ['eyebrow' => $cfg['eyebrow'], 'title' => $cfg['title'], 'sub' => $cfg['sub']])
  <section class="sect" style="padding-top:20px"><div class="grid g3">
    @foreach(Site::get('solutions', []) as $i => $s)<div class="card fcard reveal d{{ $i % 3 + 1 }}"><div class="ic"><x-icon :name="$s['icon']"/></div><h3>{{ $s['title'] }}</h3><ul>@foreach($s['points'] as $pt)<li>{{ $pt }}</li>@endforeach</ul></div>@endforeach
  </div></section>
  <div class="band reveal"><div><h2>{{ $cfg['band_title'] }}</h2><p style="margin:6px 0 0;color:#cfd9f7">{{ $cfg['band_text'] }}</p></div><a class="btn btn-primary" href="{{ route('contact') }}">{{ $cfg['band_button'] }}</a></div>
@elseif($page === 'about')
  @include('partials.pagehero', ['eyebrow' => $cfg['eyebrow'], 'title' => $cfg['title'], 'sub' => $cfg['sub']])
  <section class="sect" style="padding-top:20px"><div class="grid g3">
    @foreach(Site::get('values', []) as $i => $v)<div class="card fcard reveal d{{ $i % 3 + 1 }}"><div class="ic"><x-icon :name="$v['icon']"/></div><h3>{{ $v['title'] }}</h3><p>{{ $v['text'] }}</p></div>@endforeach
  </div></section>
  <div class="stats reveal" style="margin-bottom:50px">
    @foreach($cfg['stats'] as $s)<div class="stat"><b data-count="{{ Site::stat($s['value']) }}">0</b><span>{{ $s['label'] }}</span></div>@endforeach
  </div>
  <div class="band reveal"><div><h2>{{ $cfg['band_title'] }}</h2></div><a class="btn btn-primary" href="{{ route('contact') }}">{{ $cfg['band_button'] }}</a></div>
@else
  <div class="prose"><h1>{{ $cfg['title'] }}</h1><p>{{ $cfg['body'] }}</p></div>
@endif
@endsection
