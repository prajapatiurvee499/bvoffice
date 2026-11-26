@extends('layouts.app')
@section('title', 'User')
@section('content')
@include('partials.head', ['title' => $u ? 'Edit user' : 'New user', 'crumb' => 'Admin'])
<div class="pagehead"><h1>{{ $u ? 'Edit user' : 'Add user' }}</h1></div>
<form class="card" method="post" enctype="multipart/form-data" action="{{ $u ? route('admin.users.update', $u) : route('admin.users.store') }}">
  @csrf @if($u) @method('PUT') @endif
  <div class="formgrid">
    <div class="field"><label>Full name <i>*</i></label><input name="name" value="{{ old('name', $u->name ?? '') }}">@error('name')<div class="err">{{ $message }}</div>@enderror</div>
    <div class="field"><label>Email <i>*</i></label><input type="email" name="email" value="{{ old('email', $u->email ?? '') }}">@error('email')<div class="err">{{ $message }}</div>@enderror</div>
    <div class="field"><label>Role <i>*</i></label><select name="role">@foreach(array_keys(config('bvinfy.roles')) as $role)<option {{ old('role', $u->role ?? 'Employee') === $role ? 'selected' : '' }}>{{ $role }}</option>@endforeach</select></div>
    <div class="field"><label>Phone</label><input name="phone" value="{{ old('phone', $u->phone ?? '') }}"></div>
    <div class="field"><label>Password {{ $u ? '(leave blank to keep)' : '' }} @unless($u)<i>*</i>@endunless</label><input type="password" name="password" autocomplete="new-password">@error('password')<div class="err">{{ $message }}</div>@enderror</div>
    @php $isPlatform = auth()->user()->isPlatformAdmin(); $co = $u->company ?? null; @endphp
    @if($isPlatform)
      <div class="field"><label>Company name <i>*</i></label><input name="company_name" list="companyList" value="{{ old('company_name', $co->name ?? '') }}" placeholder="Leave blank only for a platform Super Admin" autocomplete="off">@error('company_name')<div class="err">{{ $message }}</div>@enderror
        <datalist id="companyList">@foreach(\App\Models\Company::orderBy('name')->pluck('name') as $cn)<option value="{{ $cn }}">@endforeach</datalist></div>
    @else
      <div class="field"><label>Company</label><input value="{{ \App\Support\Tenant::company()->name ?? '' }}" disabled></div>
    @endif
    <div class="field"><label>Company logo (optional)</label><input type="file" name="company_logo" accept="image/png,image/jpeg,image/gif">@error('company_logo')<div class="err">{{ $message }}</div>@enderror
      @php $curLogo = $isPlatform ? ($co->logo ?? null) : (\App\Support\Tenant::company()->logo ?? null); @endphp
      @if($curLogo)<small class="muted">Current logo: <img class="co-img" src="{{ asset($curLogo) }}" alt="" style="vertical-align:middle"></small>@endif</div>
    <div class="field"><label>Company address (optional)</label><input name="company_address" value="{{ old('company_address', $isPlatform ? ($co->address ?? '') : (\App\Support\Tenant::company()->address ?? '')) }}">@error('company_address')<div class="err">{{ $message }}</div>@enderror</div>
    <div class="field"><label>GSTIN / CIN (optional)</label><input name="company_gstin" value="{{ old('company_gstin', $isPlatform ? ($co->gstin ?? '') : (\App\Support\Tenant::company()->gstin ?? '')) }}">@error('company_gstin')<div class="err">{{ $message }}</div>@enderror</div>
    <div class="field"><label>Account status</label><select name="active"><option value="1" {{ ($u->active ?? true) ? 'selected' : '' }}>Active</option><option value="0" {{ ($u->active ?? true) ? '' : 'selected' }}>Disabled</option></select></div>
  </div>
  <div class="formfoot"><button class="btn btn-primary">Save</button><a class="btn" href="{{ route('admin.users') }}">Cancel</a></div>
</form>
@endsection
