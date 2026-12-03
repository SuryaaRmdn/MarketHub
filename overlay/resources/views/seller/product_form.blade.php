@extends('layouts.panel')
@section('title', 'Form produk')
@section('panel')
<h4 class="mb-3">{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</h4>
<form method="POST" enctype="multipart/form-data" class="card card-body" style="max-width:700px"
      action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}">
  @csrf @if ($product->exists) @method('PUT') @endif
  <label class="form-label">Nama produk</label><input name="name" value="{{ old('name', $product->name) }}" class="form-control mb-3" required>
  <label class="form-label">Kategori</label>
  <select name="category_id" class="form-select mb-3" required>
    @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
  </select>
  <label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control mb-3">{{ old('description', $product->description) }}</textarea>
  <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Harga (Rp)</label><input type="number" name="price" min="100" value="{{ old('price', $product->price) }}" class="form-control" required></div>
  <div class="col-md-6 mb-3"><label class="form-label">Stok</label><input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="form-control" required></div></div>
  <label class="form-label">Foto (JPG/PNG/WEBP, maks 2 MB)</label><input type="file" name="image" accept="image/*" class="form-control mb-3">
  <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="{{ route('seller.products') }}">Batal</a></div>
  @unless ($product->exists)<small class="text-muted mt-2">Produk baru menunggu persetujuan admin sebelum tampil di katalog.</small>@endunless
</form>
@endsection
