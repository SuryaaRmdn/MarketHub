@extends('layouts.app')
@section('content')
@php
  $menus = [
    'seller' => ['seller.dashboard' => ['Dashboard', 'bi-speedometer2'], 'seller.products' => ['Produk', 'bi-box-seam'], 'seller.orders' => ['Pesanan', 'bi-receipt']],
    'admin'  => ['admin.dashboard' => ['Dashboard', 'bi-speedometer2'], 'admin.stores' => ['Toko', 'bi-shop'], 'admin.products' => ['Produk', 'bi-box-seam'],
                 'admin.categories' => ['Kategori', 'bi-tags'], 'admin.orders' => ['Pesanan', 'bi-receipt']],
  ][auth()->user()->role];
@endphp
<div class="row g-4">
  <aside class="col-lg-2">
    <div class="list-group side">
      @foreach ($menus as $route => [$label, $icon])
        <a href="{{ route($route) }}" class="list-group-item list-group-item-action {{ request()->routeIs($route) ? 'active' : '' }}">
          <i class="bi {{ $icon }}"></i> {{ $label }}</a>
      @endforeach
    </div>
  </aside>
  <section class="col-lg-10">@yield('panel')</section>
</div>
@endsection
