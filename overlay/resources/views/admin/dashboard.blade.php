@extends('layouts.panel')
@section('title', 'Dashboard admin')
@section('panel')
<h4 class="mb-3">Dashboard admin</h4>
<div class="row g-3 mb-4">
  @foreach (['Pembeli' => $users, 'Toko aktif' => $stores, 'Perlu moderasi' => $pending, 'Produk' => $products, 'Pesanan' => $orders,
             'Omzet (selesai)' => 'Rp ' . number_format($gross, 0, ',', '.'), 'Komisi' => 'Rp ' . number_format($commission, 0, ',', '.')] as $l => $v)
    <div class="col-6 col-md-3"><div class="card card-body"><div class="small text-muted">{{ $l }}</div><div class="stat">{{ $v }}</div></div></div>
  @endforeach
</div>
<h6>Pesanan terbaru</h6>
<div class="card"><div class="table-responsive"><table class="table mb-0"><tbody>
  @foreach ($latest as $o)<tr><td>{{ $o->number }}</td><td>{{ $o->user->name }}</td><td>@rp($o->total)</td><td>@include('partials.badge', ['s' => $o->payment_status])</td></tr>@endforeach
</tbody></table></div></div>
@endsection
