<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') · OfficeManager</title>
<link rel="stylesheet" href="{{ asset('css/bvinfy.css') }}">
</head>
<body>
@php
  $u = auth()->user();
  $all = \App\Support\Modules::all();
  $routeKey = request()->route('key');
  $active = $routeKey ? ($all[$routeKey]['group'] ?? 'home') : (request()->routeIs('admin.*') ? 'admin' : 'home');
  $firstOf = function ($g) use ($all) {
      foreach ($all as $k => $r) { if ($r['group'] === $g && \App\Support\Modules::allowed($r)) return $k; }
      return null;
  };
  $pending = \App\Support\Tenant::scope(\Illuminate\Support\Facades\DB::table('approvals')->whereNull('deleted_at')->where('status', 'Pending'))->count();
  $co = \App\Support\Tenant::company();
  $companies = $u->isPlatformAdmin() ? \App\Models\Company::orderBy('name')->get(['id', 'name']) : collect();
  $railGroups = collect(config('bvinfy.groups'))->filter(fn ($g, $k) => $k !== 'home' && $u->canGroup($k) && $firstOf($k));
@endphp
<div class="shell">
  <header class="top">
    <button class="icon-btn menu-btn" type="button" aria-label="Menu"><x-icon name="menu"/></button>
    <a class="brand" href="{{ route('dashboard') }}"><span class="logo">O</span></a>
    @unless($u->readOnly())
      <a class="pill" href="{{ route('res.create', $u->canGroup('crm') ? 'leads' : 'tasks') }}"><x-icon name="plus"/> {{ $u->canGroup('crm') ? 'New lead' : 'New task' }}</a>
    @endunless
    <div class="spacer"></div>
    <form class="gs" action="{{ route('search') }}" method="get"><x-icon name="search"/><input name="q" placeholder="Search everything…" value="{{ request('q') }}"></form>
    <a class="icon-btn" href="{{ route('res.index', 'approvals') }}" title="Pending approvals"><x-icon name="bell"/>@if($pending)<span class="dot">{{ $pending }}</span>@endif</a>
    <details class="profile">
      <summary class="icon-btn"><x-icon name="user"/></summary>
      <div class="menu">
        <div class="who"><b>{{ $u->name }}</b><br><span class="muted">{{ $u->role }}</span></div>
        <form method="post" action="{{ route('logout') }}">@csrf<button type="submit"><x-icon name="logout"/> Sign out</button></form>
      </div>
    </details>
  </header>

  <div class="body">
    <aside class="rail">
      <a href="{{ route('dashboard') }}" class="{{ $active === 'home' ? 'on' : '' }}"><x-icon name="home"/>Home</a>
      @foreach($railGroups as $g => $meta)
        <a href="{{ route('res.index', $firstOf($g)) }}" class="{{ $active === $g ? 'on' : '' }}"><x-icon :name="$meta['icon']"/>{{ $meta['title'] }}</a>
      @endforeach
      <a href="{{ route('reports') }}" class="{{ request()->routeIs('reports') ? 'on' : '' }}"><x-icon name="chart"/>Reports</a>
      @if($u->isAdmin())
        <a href="{{ route('admin.users') }}" class="{{ $active === 'admin' ? 'on' : '' }}"><x-icon name="settings"/>Admin</a>
      @endif
    </aside>

    <aside class="side">
      <div class="lbl">Company</div>
      @if($u->isPlatformAdmin())
        <form method="post" action="{{ route('admin.company.switch') }}" class="coswitch">@csrf
          <select name="company_id" onchange="this.form.submit()" aria-label="Select company">
            <option value="">All companies</option>
            @foreach($companies as $c)<option value="{{ $c->id }}" {{ $co && (int) $co->id === (int) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
          </select>
        </form>
      @else
        <div class="box"><span class="coname">@if($co && $co->logo)<img class="co-img" src="{{ asset($co->logo) }}" alt="">@endif{{ $co ? $co->name : 'No company' }}</span> <x-icon name="chevron" style="transform:rotate(90deg)"/></div>
      @endif
      <input id="menuFilter" class="filter" placeholder="Search menu">
      <nav>
        @if($active === 'home')
          <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><x-icon name="home"/>Dashboard</a>
          @foreach(['tasks', 'approvals'] as $k)
            <a href="{{ route('res.index', $k) }}" class="{{ $routeKey === $k ? 'on' : '' }}"><x-icon :name="$all[$k]['icon']"/>{{ $all[$k]['title'] }}<x-icon name="chevron" class="i chev"/></a>
          @endforeach
          <a href="{{ route('reports') }}" class="{{ request()->routeIs('reports') ? 'on' : '' }}"><x-icon name="chart"/>Reports &amp; analytics<x-icon name="chevron" class="i chev"/></a>
          <a href="{{ route('search') }}"><x-icon name="search"/>Global search</a>
        @elseif($active === 'admin')
          <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'on' : '' }}"><x-icon name="users"/>Users<x-icon name="chevron" class="i chev"/></a>
          <a href="{{ route('admin.roles') }}" class="{{ request()->routeIs('admin.roles') ? 'on' : '' }}"><x-icon name="lock"/>Roles &amp; permissions</a>
          <a href="{{ route('admin.audit') }}" class="{{ request()->routeIs('admin.audit') ? 'on' : '' }}"><x-icon name="shield"/>Audit log</a>
          @if($u->isPlatformAdmin())
            <a href="{{ route('admin.inquiries') }}" class="{{ request()->routeIs('admin.inquiries*') ? 'on' : '' }}"><x-icon name="mail"/>Website inquiries</a>
            <a href="{{ route('admin.site') }}" class="{{ request()->routeIs('admin.site*') ? 'on' : '' }}"><x-icon name="menu"/>Website content</a>
          @endif
        @else
          <div class="sec">{{ config('bvinfy.groups.' . $active . '.title') }}</div>
          @foreach($all as $k => $r)
            @if($r['group'] === $active && \App\Support\Modules::allowed($r))
              <a href="{{ route('res.index', $k) }}" class="{{ $routeKey === $k ? 'on' : '' }}"><x-icon :name="$r['icon']"/>{{ $r['title'] }}<x-icon name="chevron" class="i chev"/></a>
            @endif
          @endforeach
        @endif
      </nav>
    </aside>

    <main class="main">
      @if(session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
      @if(session('err'))<div class="alert err">{{ session('err') }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
<script src="{{ asset('js/bvinfy.js') }}"></script>
@stack('scripts')
</body>
</html>
