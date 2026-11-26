@extends('layouts.app')
@section('title', 'Roles')
@section('content')
@include('partials.head', ['title' => 'Roles & permissions', 'crumb' => 'Admin'])
<div class="pagehead"><h1>Roles &amp; permissions</h1></div>
<div class="card"><div class="tw"><table>
  <thead><tr><th>Role</th><th>HRM</th><th>CRM</th><th>ERP</th><th>Admin</th><th>Salary / payroll</th><th>Write access</th></tr></thead><tbody>
  @foreach(config('bvinfy.roles') as $role => $g)
    <tr><td><b>{{ $role }}</b></td>
      @foreach(['hrm', 'crm', 'erp', 'admin'] as $m)<td>{!! in_array($m, $g) ? '<span class="badge good">Yes</span>' : '<span class="muted">—</span>' !!}</td>@endforeach
      <td>{!! in_array($role, config('bvinfy.sensitive_roles')) ? '<span class="badge good">Yes</span>' : '<span class="muted">Hidden</span>' !!}</td>
      <td>{!! $role === 'Auditor' ? '<span class="badge warn">Read-only</span>' : '<span class="badge good">Yes</span>' !!}</td></tr>
  @endforeach</tbody></table></div></div>
<p class="muted">Edit the matrix in <code>config/bvinfy.php</code> (<code>roles</code> and <code>sensitive_roles</code>). Tasks, approvals, leave requests and expenses are open to every signed-in role.</p>
@endsection

z