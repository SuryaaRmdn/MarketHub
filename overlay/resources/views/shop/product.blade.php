@extends('layouts.app')
@section('title', $product->name)
@section('content')
<nav class="small mb-3"><a href="{{ route('catalog') }}">Katalog</a> / {{ $product->category->name }}</nav>
<div class="row g-4">
  <div class="col-md-5"><div class="card"><div class="thumb" style="border-radius:12px">
    @if ($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<i class="bi bi-box-seam"></i>@endif</div></div></div>
  <div class="col-md-7">
    <h3>{{ $product->name }}</h3>
    <div class="fs-3 price mb-2">@rp($product->price)</div>
    <p class="mb-1"><i class="bi bi-shop"></i> <a href="{{ route('catalog', ['store' => $product->store_id]) }}">{{ $product->store->name }}</a></p>
    <p class="text-muted">
      @if ($product->reviews->count())<i class="bi bi-star-fill text-warning"></i> {{ number_format($product->reviews->avg('rating'), 1) }} ({{ $product->reviews->count() }} ulasan) ·@endif
      Stok {{ $product->stock }}
    </p>
    <p>{{ $product->description }}</p>

    @guest<a class="btn btn-primary" href="{{ route('login') }}">Masuk untuk membeli</a>@endguest
    @if (auth()->check() && auth()->user()->role === 'buyer')
      @if ($product->stock > 0)
        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex flex-wrap gap-2">@csrf
          <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width:90px">
          <button class="btn btn-outline-primary"><i class="bi bi-cart-plus"></i> Tambah ke keranjang</button>
          <button class="btn btn-primary" name="buy" value="1">Beli sekarang</button>
        </form>
      @else<span class="badge text-bg-secondary">Stok habis</span>@endif
    @endif
  </div>
</div>

<h5 class="mt-5">Ulasan</h5>
@if ($canReview)
  <form method="POST" action="{{ route('review', $product) }}" class="card card-body mb-3">@csrf
    <div class="row g-2"><div class="col-md-3"><select name="rating" class="form-select">@foreach ([5, 4, 3, 2, 1] as $n)<option value="{{ $n }}">{{ $n }} bintang</option>@endforeach</select></div>
    <div class="col-md-7"><input name="body" class="form-control" placeholder="Tulis ulasan"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Kirim</button></div></div>
  </form>
@endif
@forelse ($product->reviews as $rv)
  <div class="card card-body mb-2"><strong>{{ $rv->user->name }}</strong>
    <div class="text-warning">@for ($i = 0; $i < $rv->rating; $i++)<i class="bi bi-star-fill"></i>@endfor</div>{{ $rv->body }}</div>
@empty<p class="text-muted">Belum ada ulasan.</p>@endforelse

@if ($related->count())
  <h5 class="mt-5">Produk terkait</h5>
  <div class="row row-cols-2 row-cols-md-4 g-3">@foreach ($related as $p)<div class="col">@include('partials.card', ['p' => $p])</div>@endforeach</div>
@endif
@endsection
