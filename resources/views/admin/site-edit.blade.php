@extends('layouts.app')
@section('title', 'Edit website section')
@section('content')
@include('partials.head', ['title' => $label, 'crumb' => 'Website content'])
<div class="pagehead"><h1>{{ $label }}</h1></div>
<form class="card" method="post" action="{{ route('admin.site.update', $key) }}">
  @csrf @method('PUT')
  <div class="field full">
    <label>{{ $scalar ? 'Text' : 'Content (JSON)' }}</label>
    <textarea name="value" rows="{{ $scalar ? 3 : 24 }}" spellcheck="false" style="{{ $scalar ? '' : 'font-family:ui-monospace,Menlo,Consolas,monospace;font-size:13px' }}">{{ old('value', $text) }}</textarea>
    @error('value')<div class="err">{{ $message }}</div>@enderror
    @unless($scalar)<small class="muted">Change the text between the quotes. Keep the brackets, commas and field names (the part before the colon) unchanged. Icon names: users, target, cube, chart, lock, check, search, shield, download, calendar, file, box, bell, settings, menu, cart, dollar, mail, clock.</small>@endunless
  </div>
  <div class="formfoot"><button class="btn btn-primary">Save</button><a class="btn" href="{{ route('admin.site') }}">Cancel</a></div>
</form>
<form method="post" action="{{ route('admin.site.reset', $key) }}" onsubmit="return confirm('Restore the original content for this section? Your edits will be lost.')" style="margin-top:12px">@csrf
  <button class="btn" type="submit">Reset to original content</button></form>
@endsection
