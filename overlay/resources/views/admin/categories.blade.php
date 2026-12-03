@extends('layouts.panel')
@section('title', 'Kategori')
@section('panel')
<h4 class="mb-3">Kategori</h4>
<form method="POST" action="{{ route('admin.categories.store') }}" class="input-group mb-3" style="max-width:420px">@csrf
  <input name="name" class="form-control" placeholder="Nama kategori baru" required><button class="btn btn-primary">Tambah</button></form>
<ul class="list-group" style="max-width:520px">
  @foreach ($categories as $c)
    <li class="list-group-item d-flex justify-content-between align-items-center">{{ $c->name }} <span class="text-muted small">{{ $c->products_count }} produk</span>
      <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="Hapus kategori?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></li>
  @endforeach
</ul>
@endsection
