@extends('layouts.app')
@section('title', 'Users')
@section('content')
@include('partials.head', ['title' => 'Users', 'crumb' => 'Admin'])
<div class="pagehead"><h1>Users</h1><a class="btn btn-primary" href="{{ route('admin.users.create') }}"><x-icon name="plus"/> Invite / add user</a></div>
<div class="card"><div class="tw"><table>
  <thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
  @foreach($users as $x)
    <tr><td>{{ $x->name }}</td><td>{{ $x->email }}</td><td>{{ $x->company->name ?? '—' }}</td><td><span class="badge info">{{ $x->role }}</span></td>
      <td><span class="badge {{ $x->active ? 'good' : 'bad' }}">{{ $x->active ? 'Active' : 'Disabled' }}</span></td>
      <td class="act"><a class="btn btn-sm" href="{{ route('admin.users.edit', $x) }}"><x-icon name="edit" style="width:15px;height:15px"/></a>
        @if($x->id !== auth()->id())<form method="post" action="{{ route('admin.users.destroy', $x) }}" data-confirm="Delete this user?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><x-icon name="trash" style="width:15px;height:15px"/></button></form>@endif</td></tr>
  @endforeach</tbody></table></div>
  @include('partials.pager', ['rows' => $users])
</div>
@endsection
