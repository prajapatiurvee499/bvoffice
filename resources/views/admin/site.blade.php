@extends('layouts.app')
@section('title', 'Website content')
@section('content')
@include('partials.head', ['title' => 'Website content', 'crumb' => 'Admin'])
<div class="pagehead"><h1>Website content</h1></div>
@if(session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
<div class="card"><p class="muted" style="margin-top:0">Everything on the public website is stored in the database. Edit a section and the site updates immediately.</p>
<div class="tw"><table>
  <thead><tr><th>Section</th><th>Key</th><th>Last edited</th><th></th></tr></thead><tbody>
  @foreach($keys as $k)
    <tr><td><b>{{ $labels[$k] ?? $k }}</b></td><td class="muted">{{ $k }}</td>
      <td class="muted">{{ isset($rows[$k]) ? \Illuminate\Support\Carbon::parse($rows[$k])->format('d M Y H:i') : 'Not saved yet' }}</td>
      <td><a class="btn" href="{{ route('admin.site.edit', $k) }}">Edit</a></td></tr>
  @endforeach</tbody></table></div></div>
@endsection
