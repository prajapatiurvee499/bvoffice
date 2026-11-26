@extends('layouts.public')
@section('title', 'Home')
@section('content')
@use('App\Support\Site')
@php $h = Site::get('hero'); $hm = Site::get('home'); @endphp
<section class="hero">
  <div class="reveal">
    <span class="pill"><x-icon name="shield"/> {{ $h['pill'] }}</span>
    <h1 style="margin-top:16px">{{ $h['title_before'] }}<em>{{ $h['title_em'] }}</em>{{ $h['title_after'] }}</h1>
    <p class="lead">{{ $h['lead'] }}</p>
    <div class="cta"><a class="btn btn-primary" href="{{ route('login') }}">{{ $h['cta_primary'] }}</a><a class="btn" href="#modules">{{ $h['cta_secondary'] }}</a></div>
  </div>
  <div class="mock float reveal d2">
    <div style="display:flex;justify-content:space-between"><b>{{ $h['mock_title'] }}</b><span class="badge good">{{ $h['mock_badge'] }}</span></div>
    <div class="grid g3" style="margin-top:14px;gap:10px">
      @foreach(Site::heroStats() as $s)
        <div class="card" style="padding:12px;margin:0"><small class="muted">{{ $s['label'] }}</small><br><b style="font-size:20px" data-count="{{ (int) $s['value'] }}">0</b></div>
      @endforeach
    </div>
    <div class="bars"><i style="height:45%"></i><i style="height:70%"></i><i style="height:55%"></i><i style="height:90%"></i><i style="height:65%"></i><i style="height:100%"></i></div>
    <small class="muted">{{ $h['mock_note'] }}</small>
  </div>
</section>

<div class="stats reveal">
  @foreach(Site::get('home_stats', []) as $s)
    <div class="stat"><b data-count="{{ Site::stat($s['value']) }}">0</b><span>{{ $s['label'] }}</span></div>
  @endforeach
</div>

<section class="sect center" id="modules"><span class="eyebrow">{{ $hm['modules']['eyebrow'] }}</span><h2>{{ $hm['modules']['title'] }}</h2><p class="sub">{{ $hm['modules']['sub'] }}</p>
  <div style="text-align:left">@include('partials.module-tabs')</div></section>

<section class="sect center"><span class="eyebrow">{{ $hm['features']['eyebrow'] }}</span><h2>{{ $hm['features']['title'] }}</h2><p class="sub">{{ $hm['features']['sub'] }}</p>
  <div class="fgrid" style="text-align:left">
    @foreach(Site::get('features', []) as $i => $f)
      <div class="card fcard reveal d{{ $i % 3 + 1 }}"><div class="ic"><x-icon :name="$f['icon']"/></div><h3>{{ $f['title'] }}</h3><p>{{ $f['text'] }}</p></div>
    @endforeach
  </div></section>

@php $steps = Site::get('steps', []); @endphp
<section class="sect center"><span class="eyebrow">{{ $hm['workflow']['eyebrow'] }}</span><h2>{{ $hm['workflow']['title'] }}</h2><p class="sub">{{ $hm['workflow']['sub'] }}</p>
  <div data-tabgroup data-stepper style="text-align:left">
    <div class="steps">
      @foreach($steps as $i => $s)<button type="button" data-tab="s{{ $i }}"><span class="dotc"><x-icon :name="$s['icon']"/></span>{{ $i + 1 }}. {{ $s['title'] }}</button>@endforeach
    </div>
    @foreach($steps as $i => $s)
      <div class="stepcard pane" data-pane="s{{ $i }}"><div><h3>{{ $s['title'] }}</h3><p>{{ $s['text'] }}</p></div><button class="btn btn-primary" type="button" data-next>{{ $hm['workflow']['next_button'] }}</button></div>
    @endforeach
  </div></section>

<section class="sect"><div class="center"><span class="eyebrow">{{ $hm['access']['eyebrow'] }}</span><h2>{{ $hm['access']['title'] }}</h2><p class="sub">{{ $hm['access']['sub'] }}</p></div>
  <div class="rolebox">
    <div class="rolelist" id="roleList">@foreach(array_keys(config('bvinfy.roles')) as $r)<button type="button" data-role="{{ $r }}">{{ $r }}</button>@endforeach</div>
    <div class="rolepanel" id="rolePanel"></div>
  </div>
  <script type="application/json" id="rolesData">@json(['roles' => config('bvinfy.roles'), 'sensitive' => config('bvinfy.sensitive_roles')])</script>
</section>

<section class="sect center"><span class="eyebrow">{{ $hm['faq']['eyebrow'] }}</span><h2>{{ $hm['faq']['title'] }}</h2><p class="sub">{{ $hm['faq']['sub'] }}</p>
  <div class="faq" style="text-align:left">@foreach(Site::get('faq', []) as $i => $f)<details {{ $i === 0 ? 'open' : '' }}><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>@endforeach</div></section>

<div class="band reveal"><div><h2>{{ $hm['band']['title'] }}</h2><p style="margin:6px 0 0;color:#cfd9f7">{{ $hm['band']['text'] }}</p></div><a class="btn btn-primary" href="{{ route('contact') }}">{{ $hm['band']['button'] }}</a></div>
@endsection
