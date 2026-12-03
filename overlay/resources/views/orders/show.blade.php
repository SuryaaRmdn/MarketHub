@extends('layouts.app')
@section('title', 'Pesanan ' . $order->number)
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Pesanan {{ $order->number }} @include('partials.badge', ['s' => $order->payment_status])</h4>
  @if ($order->payment_status === 'unpaid')
    <div class="d-flex gap-2">
      <form method="POST" action="{{ route('orders.pay', $order) }}">@csrf<button class="btn btn-success">Bayar (mode uji)</button></form>
      <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini?">@csrf<button class="btn btn-outline-danger">Batalkan</button></form>
    </div>
  @endif
</div>
<div class="card card-body mb-3 small">
  <strong>{{ $order->recipient }}</strong> · {{ $order->phone }}<br>{{ $order->address }}<br>
  Pengiriman: {{ config('markethub.shipping.' . $order->shipping_method . '.label') }}
</div>
@foreach ($order->subOrders as $sub)
  <div class="card mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <span class="fw-semibold"><i class="bi bi-shop"></i> {{ $sub->store->name }}</span>@include('partials.badge', ['s' => $sub->status])</div>
    <ul class="list-group list-group-flush">
      @foreach ($sub->items as $it)
        <li class="list-group-item d-flex justify-content-between"><span>{{ $it->name }} × {{ $it->qty }}</span><span>@rp($it->price * $it->qty)</span></li>
      @endforeach
      <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted">Ongkir @rp($sub->shipping) @if ($sub->tracking_no) · Resi: <strong>{{ $sub->tracking_no }}</strong>@endif</span>
        @if ($sub->status === 'shipped')
          <form method="POST" action="{{ route('orders.confirm', $sub) }}" data-confirm="Pesanan sudah diterima?">@csrf<button class="btn btn-primary btn-sm">Pesanan diterima</button></form>
        @elseif ($sub->status === 'done')
          @foreach ($sub->items as $it)@if ($it->product_id)<a class="btn btn-sm btn-outline-primary" href="{{ route('product', \App\Models\Product::find($it->product_id)) }}">Ulas {{ Str::limit($it->name, 20) }}</a>@endif @endforeach
        @endif
      </li>
    </ul>
  </div>
@endforeach
<div class="text-end fs-5 fw-bold">Total: @rp($order->total)</div>
@endsection
