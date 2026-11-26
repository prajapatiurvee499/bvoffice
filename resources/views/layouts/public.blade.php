<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
@use('App\Support\Site')
<title>@yield('title', Site::get('brand.name')) · {{ Site::get('brand.title_suffix') }}</title>
<link rel="stylesheet" href="{{ asset('css/bvinfy.css') }}"></head>
<body>
<header class="pub-nav" id="pubNav">
  <a class="brand" href="{{ route('home') }}"><span class="logo">{{ Site::get('brand.logo') }}</span> {{ Site::get('brand.name') }}</a>
  <nav>
    @foreach(Site::get('nav', []) as $n)
      <a href="{{ Site::link($n['link']) }}" class="{{ request()->routeIs($n['link']) ? 'on' : '' }}">{{ $n['label'] }}</a>
    @endforeach
  </nav>
  @auth<a class="btn btn-primary" href="{{ route('dashboard') }}">Open dashboard</a>@else<a class="btn btn-primary" href="{{ route('login') }}"><x-icon name="lock"/> Login</a>@endauth
  <button class="nav-toggle" type="button" aria-label="Menu"><x-icon name="menu"/></button>
</header>
@yield('content')
<footer class="pub2">
  <div class="cols">
    <div><a class="brand" style="width:auto;color:#fff;margin:0 0 10px" href="{{ route('home') }}"><span class="logo" style="background:#B6CCFE;color:#14224A">{{ Site::get('brand.logo') }}</span> {{ Site::get('brand.name') }}</a>
      <p style="margin:0;max-width:300px">{{ Site::get('brand.footer_blurb') }}</p></div>
    <div><h4>Product</h4><a href="{{ route('features') }}">Features</a><a href="{{ route('solutions') }}">Solutions</a><a href="{{ route('login') }}">Login</a></div>
    <div><h4>Company</h4><a href="{{ route('about') }}">About</a><a href="{{ route('contact') }}">Contact</a></div>
    <div><h4>Legal</h4><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a></div>
  </div>
  <div class="copy"><span>© {{ date('Y') }} {{ Site::get('brand.name') }}. All rights reserved.</span><span>{{ Site::get('brand.footer_note') }}</span></div>
</footer>
<script src="{{ asset('js/site.js') }}"></script>
</body></html>
