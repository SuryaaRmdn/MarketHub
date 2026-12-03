@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h4 class="mb-3">Keranjang</h4>
@forelse ($groups as $storeName => $items)
  <div class="card mb-3"><div class="card-header bg-white fw-semibold"><i class="bi bi-shop"></i> {{ $storeName }}</div>
    <ul class="list-group list-group-flush">
      @foreach ($items as $i)
        <li class="list-group-item d-flex flex-wrap align-items-center gap-3">
          <input type="checkbox" class="form-check-input" name="items[]" value="{{ $i->id }}" form="checkoutForm" checked aria-label="Pilih">
          <div class="flex-grow-1"><a href="{{ route('product', $i->product) }}">{{ $i->product->name }}</a>
            <div class="small text-muted">@rp($i->product->price) · stok {{ $i->product->stock }}</div></div>
          <form method="POST" action="{{ route('cart.update', $i) }}" class="d-flex gap-1">@csrf @method('PATCH')
            <input type="number" name="qty" value="{{ $i->qty }}" min="1" max="{{ $i->product->stock }}" class="form-control form-control-sm" style="width:80px">
            <button class="btn btn-sm btn-outline-secondary">Ubah</button></form>
          <strong style="min-width:110px" class="text-end">@rp($i->product->price * $i->qty)</strong>
          <form method="POST" action="{{ route('cart.destroy', $i) }}" data-confirm="Hapus produk dari keranjang?">@csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button></form>
        </li>
      @endforeach
    </ul></div>
@empty
  <div class="text-center text-muted py-5"><i class="bi bi-cart-x fs-1"></i><p>Keranjang masih kosong.</p><a href="{{ route('catalog') }}" class="btn btn-primary">Cari produk</a></div>
@endforelse
@if ($groups->count())
  <form id="checkoutForm" action="{{ route('checkout') }}" class="text-end"><button class="btn btn-primary btn-lg">Lanjut ke checkout</button></form>
@endif
@endsection
