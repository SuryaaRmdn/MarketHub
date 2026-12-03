@extends('layouts.app')
@section('title', 'Katalog')
@section('content')
<div class="row g-4">
  <aside class="col-lg-3">
    <form class="card card-body">
      <h6>Filter</h6>
      <input type="hidden" name="store" value="{{ request('store') }}">
      <input name="q" value="{{ request('q') }}" class="form-control mb-2" placeholder="Kata kunci">
      <select name="category" class="form-select mb-2">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
      </select>
      <div class="input-group mb-2"><input name="min" value="{{ request('min') }}" class="form-control" placeholder="Harga min"><input name="max" value="{{ request('max') }}" class="form-control" placeholder="Harga maks"></div>
      <select name="rating" class="form-select mb-2">
        <option value="">Semua rating</option>
        @foreach ([4, 3, 2] as $n)<option value="{{ $n }}" @selected(request('rating') == $n)>{{ $n }}+ bintang</option>@endforeach
      </select>
      <select name="sort" class="form-select mb-2">
        @foreach (['' => 'Terbaru', 'cheap' => 'Harga terendah', 'expensive' => 'Harga tertinggi', 'rating' => 'Rating tertinggi'] as $k => $l)
          <option value="{{ $k }}" @selected(request('sort') == $k)>{{ $l }}</option>@endforeach
      </select>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="stock" value="1" id="st" @checked(request('stock'))><label class="form-check-label" for="st">Hanya stok tersedia</label></div>
      <button class="btn btn-primary">Terapkan</button>
    </form>
  </aside>
  <section class="col-lg-9">
    <h4 class="mb-3">{{ $store ? 'Toko: ' . $store->name : 'Katalog produk' }}</h4>
    @if ($store)<p class="text-muted">{{ $store->description }}</p>@endif
    <div class="row row-cols-2 row-cols-md-3 g-3">
      @forelse ($products as $p)<div class="col">@include('partials.card', ['p' => $p])</div>
      @empty<div class="col-12 text-center text-muted py-5"><i class="bi bi-search fs-1"></i><p>Produk tidak ditemukan. Coba ubah filter.</p></div>@endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
  </section>
</div>
@endsection
