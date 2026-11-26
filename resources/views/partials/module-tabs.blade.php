@use('App\Support\Site')
@php
  $mods = Site::get('modules', []);
  $samples = Site::get('module_samples', []);
@endphp
<div data-tabgroup>
  <div class="tab-btns">
    @foreach($mods as $k => $m)<button type="button" data-tab="{{ $k }}"><x-icon :name="$m['icon']"/> {{ $m['title'] }}</button>@endforeach
  </div>
  @foreach($mods as $k => $m)
    <div class="pane split" data-pane="{{ $k }}">
      <div><h3 style="font-size:26px">{{ $m['tagline'] }}</h3>
        <ul class="checks">@foreach($m['features'] as $f)<li>{{ $f }}</li>@endforeach</ul></div>
      <div class="minicard"><div class="mh"><span>{{ $m['title'] }} preview</span><x-icon :name="$m['icon']"/></div>
        @foreach(($samples[$k] ?? []) as $row)<div class="mr"><span>{{ $row['text'] }}</span><span class="badge {{ \App\Support\Modules::badge($row['status']) }}">{{ $row['status'] }}</span></div>@endforeach
        <div class="mf">{{ Site::get('module_sample_note') }}</div></div>
    </div>
  @endforeach
</div>
