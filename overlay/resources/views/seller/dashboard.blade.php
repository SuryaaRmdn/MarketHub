@extends('layouts.panel')
@section('title', 'Dashboard penjual')
@section('panel')
<h4 class="mb-3">{{ $store->name }} @include('partials.badge', ['s' => $store->status])</h4>
@if ($store->status === 'pending')<div class="alert alert-warning">Toko menunggu persetujuan admin. Anda belum bisa menambah produk.</div>@endif
@if ($store->status === 'rejected')<div class="alert alert-danger">Pengajuan ditolak: {{ $store->reject_reason }}</div>@endif
<div class="row g-3 mb-4">
  @foreach (['Produk aktif' => $active, 'Pesanan perlu diproses' => $newOrders, 'Omzet kotor' => 'Rp ' . number_format($gross, 0, ',', '.'),
             'Komisi marketplace' => 'Rp ' . number_format($commission, 0, ',', '.'), 'Estimasi bersih' => 'Rp ' . number_format($gross - $commission, 0, ',', '.')] as $l => $v)
    <div class="col-6 col-md-4"><div class="card card-body"><div class="small text-muted">{{ $l }}</div><div class="stat">{{ $v }}</div></div></div>
  @endforeach
</div>
<h6>Stok menipis</h6>
@forelse ($low as $p)<div class="alert alert-warning py-2">{{ $p->name }} — sisa {{ $p->stock }}</div>@empty<p class="text-muted">Semua stok aman.</p>@endforelse
@endsection
