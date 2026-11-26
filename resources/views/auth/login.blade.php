<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login · OfficeManager</title>
<link rel="stylesheet" href="{{ asset('css/bvinfy.css') }}"></head>
<body><div class="login-wrap"><form class="login" method="post" action="{{ route('login.attempt') }}">@csrf
  <span class="logo">O</span><h1>Welcome back</h1><p class="muted" style="margin:0 0 20px">Sign in to your OfficeManager workspace.</p>
  @error('email')<div class="alert err">{{ $message }}</div>@enderror
  <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
  <div class="field"><label for="password">Password</label><div class="pw"><input id="password" type="password" name="password" required><button type="button" data-toggle-pw="password">Show</button></div></div>
  <label style="display:flex;gap:8px;align-items:center;margin-bottom:18px"><input type="checkbox" name="remember" value="1" style="width:auto"> Keep me signed in</label>
  <button class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">Sign in</button>
  <p class="muted" style="text-align:center;margin:16px 0 0;font-size:13px">Access is by invitation. Contact your administrator for an account.<br><a href="{{ route('home') }}">← Back to website</a></p>
</form></div><script src="{{ asset('js/bvinfy.js') }}"></script></body></html>
