@extends('layouts.panel')
@section('title', 'Toko')
@section('panel')
<h4 class="mb-3">Pengajuan & daftar toko</h4>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Toko</th><th>Pemilik</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
  @foreach ($stores as $s)
    <tr><td>{{ $s->name }}</td><td>{{ $s->user->name }}<div class="small text-muted">{{ $s->user->email }}</div></td><td>@include('partials.badge', ['s' => $s->status])</td>
      <td><form method="POST" action="{{ route('admin.stores.status', $s) }}" class="d-flex gap-1 flex-wrap">@csrf @method('PATCH')
        <button name="status" value="approved" class="btn btn-sm btn-success">Setujui</button>
        <input name="reject_reason" class="form-control form-control-sm" style="width:170px" placeholder="Alasan jika ditolak">
        <button name="status" value="rejected" class="btn btn-sm btn-outline-danger">Tolak</button></form></td></tr>
  @endforeach
</tbody></table></div></div>
<div class="mt-3">{{ $stores->links() }}</div>
@endsection
