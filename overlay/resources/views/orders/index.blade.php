@extends('layouts.app')
@section('title', 'Pesanan saya')
@section('content')
<h4 class="mb-3">Pesanan saya</h4>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Nomor</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th></th></tr></thead>
  <tbody>
  @forelse ($orders as $o)
    <tr><td>{{ $o->number }}</td><td>{{ $o->created_at->format('d M Y') }}</td><td>@rp($o->total)</td>
      <td>@include('partials.badge', ['s' => $o->payment_status])</td>
      <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show', $o) }}">Detail</a></td></tr>
  @empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>@endforelse
  </tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
