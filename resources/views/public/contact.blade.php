@extends('layouts.public')
@use('App\Support\Site')
@php $c = Site::get('pages.contact'); @endphp
@section('title', 'Contact')
@section('content')
@include('partials.pagehero', ['eyebrow' => $c['eyebrow'], 'title' => $c['title'], 'sub' => $c['sub']])
<div class="two">
  <div>
    <div class="infocard reveal"><span class="ic"><x-icon name="mail"/></span><div><b>{{ $c['email_label'] }}</b><br><span class="muted">{{ Site::get('contact_email') }}</span></div></div>
    @foreach($c['cards'] as $i => $card)
      <div class="infocard reveal d{{ $i + 1 }}"><span class="ic"><x-icon :name="$card['icon']"/></span><div><b>{{ $card['title'] }}</b><br><span class="muted">{{ $card['text'] }}</span></div></div>
    @endforeach
  </div>
  <div>
    @if(session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
    <form class="card" method="post" action="{{ route('contact.send') }}">@csrf
      <div class="formgrid">
        @foreach([['name', 'Your name *', 'text'], ['email', 'Email *', 'email'], ['phone', 'Phone', 'text'], ['company', 'Company', 'text']] as [$n, $l, $t])
          <div class="field"><label>{{ $l }}</label><input type="{{ $t }}" name="{{ $n }}" value="{{ old($n) }}">@error($n)<div class="err">{{ $message }}</div>@enderror</div>
        @endforeach
        <div class="field full"><label>Message *</label><textarea name="message" rows="4">{{ old('message') }}</textarea>@error('message')<div class="err">{{ $message }}</div>@enderror</div>
      </div>
      <div class="formfoot"><button class="btn btn-primary">{{ $c['submit_button'] }}</button></div>
    </form>
  </div>
</div>
<section class="sect center" style="padding-top:0"><h2>{{ $c['faq_title'] }}</h2><br>
  <div class="faq" style="text-align:left">@foreach(array_slice(Site::get('faq', []), 0, (int) $c['faq_count']) as $f)<details><summary>{{ $f['q'] }}</summary><p>{{ $f['a'] }}</p></details>@endforeach</div></section>
@endsection
