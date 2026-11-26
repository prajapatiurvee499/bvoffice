@extends('layouts.app')
@section('title', 'Website inquiries')
@section('content')
@include('partials.head', ['title' => 'Website inquiries', 'crumb' => 'Admin'])
<div class="pagehead"><h1>Website inquiries</h1></div>
<div class="card"><div class="tw"><table>
  <thead><tr><th>Received</th><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Message</th><th>Status</th><th></th></tr></thead><tbody>
  @forelse($rows as $x)
    <tr>
      <td>{{ $x->created_at?->format('d M Y, H:i') }}</td>
      <td>{{ $x->name }}</td>
      <td>{{ $x->email }}</td>
      <td>{{ $x->phone ?: '—' }}</td>
      <td>{{ $x->company ?: '—' }}</td>
      <td style="max-width:320px">{{ \Illuminate\Support\Str::limit($x->message, 140) }}</td>
      <td>
        <form method="post" action="{{ route('admin.inquiries.update', $x) }}" style="display:flex;gap:6px;align-items:center">@csrf @method('PUT')
          <select name="status" onchange="this.form.submit()">@foreach(\App\Models\Inquiry::STATUSES as $st)<option {{ $x->status === $st ? 'selected' : '' }}>{{ $st }}</option>@endforeach</select>
        </form>
      </td>
      <td class="act"><form method="post" action="{{ route('admin.inquiries.destroy', $x) }}" data-confirm="Delete this inquiry?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><x-icon name="trash" style="width:15px;height:15px"/></button></form></td>
    </tr>
  @empty
    <tr><td colspan="8" class="empty">No inquiries yet. Messages sent from the website contact form appear here.</td></tr>
  @endforelse</tbody></table></div>
  @include('partials.pager', ['rows' => $rows])
</div>
@endsection
