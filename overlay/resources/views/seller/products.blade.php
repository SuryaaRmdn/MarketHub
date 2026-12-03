@extends('layouts.panel')
@section('title', 'Produk saya')
@section('panel')
<div class="d-flex justify-content-between mb-3"><h4>Produk</h4><a href="{{ route('seller.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah produk</a></div>
<form class="row g-2 mb-3"><div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk"></div>
  <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>
    @foreach (['pending', 'active', 'rejected', 'inactive'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
  <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead><tbody>
  @forelse ($products as $p)
    <tr><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>@rp($p->price)</td><td>{{ $p->stock }}</td><td>@include('partials.badge', ['s' => $p->status])</td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('seller.products.edit', $p) }}">Ubah</a>
        @if (in_array($p->status, ['active', 'inactive']))
          <form class="d-inline" method="POST" action="{{ route('seller.products.toggle', $p) }}">@csrf @method('PATCH')
            <button class="btn btn-sm btn-outline-secondary">{{ $p->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
        @endif
        <form class="d-inline" method="POST" action="{{ route('seller.products.destroy', $p) }}" data-confirm="Hapus produk ini?">@csrf @method('DELETE')
          <button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
  @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>@endforelse
  </tbody></table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
