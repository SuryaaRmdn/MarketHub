@extends('layouts.panel')
@section('title', 'Moderasi produk')
@section('panel')
<h4 class="mb-3">Moderasi produk</h4>
<form class="mb-3"><select name="status" class="form-select w-auto d-inline" onchange="this.form.submit()"><option value="">Semua status</option>
  @foreach (['pending', 'active', 'rejected', 'inactive'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Produk</th><th>Toko</th><th>Harga</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
  @foreach ($products as $p)
    <tr><td>{{ $p->name }} @if ($p->featured)<i class="bi bi-star-fill text-warning"></i>@endif</td><td>{{ $p->store->name }}</td><td>@rp($p->price)</td><td>@include('partials.badge', ['s' => $p->status])</td>
      <td class="text-nowrap"><form class="d-inline" method="POST" action="{{ route('admin.products.status', $p) }}">@csrf @method('PATCH')
        <button name="status" value="active" class="btn btn-sm btn-success">Setujui</button>
        <button name="status" value="rejected" class="btn btn-sm btn-outline-danger">Tolak</button>
        <button name="status" value="inactive" class="btn btn-sm btn-outline-secondary">Nonaktifkan</button></form>
        <form class="d-inline" method="POST" action="{{ route('admin.products.featured', $p) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-warning">Unggulan</button></form></td></tr>
  @endforeach
</tbody></table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
