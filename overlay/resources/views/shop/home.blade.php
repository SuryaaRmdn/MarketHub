@extends('layouts.app')
@section('content')
<section class="hero rounded-4 p-4 p-md-5 mb-4">
  <h1 class="fw-bold">Belanja dari banyak toko, dalam satu keranjang.</h1>
  <p class="mb-4">Temukan produk dari penjual terpercaya dan lacak pesanan dengan mudah.</p>
  <a href="{{ route('catalog') }}" class="btn btn-light btn-lg">Mulai belanja</a>
</section>

<div class="d-flex gap-2 overflow-auto pb-2 mb-4">
  @foreach ($categories as $c)
    <a class="btn btn-outline-primary rounded-pill text-nowrap" href="{{ route('catalog', ['category' => $c->id]) }}">{{ $c->name }}</a>
  @endforeach
</div>

@foreach (['Produk unggulan' => $featured, 'Produk terbaru' => $latest] as $title => $list)
  <h4 class="mb-3">{{ $title }}</h4>
  <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
    @forelse ($list as $p)<div class="col">@include('partials.card', ['p' => $p])</div>
    @empty<p class="text-muted">Belum ada produk.</p>@endforelse
  </div>
@endforeach

<h4 class="mb-3">Toko pilihan</h4>
<div class="row row-cols-2 row-cols-md-4 g-3">
  @foreach ($stores as $s)
    <div class="col"><a class="card h-100 text-decoration-none" href="{{ route('catalog', ['store' => $s->id]) }}">
      <div class="card-body"><i class="bi bi-shop fs-3 text-primary"></i><div class="fw-semibold text-dark">{{ $s->name }}</div>
      <div class="small text-muted">{{ Str::limit($s->description, 60) }}</div></div></a></div>
  @endforeach
</div>
@endsection
