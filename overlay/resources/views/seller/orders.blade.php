@extends('layouts.panel')
@section('title', 'Pesanan masuk')
@section('panel')
<h4 class="mb-3">Pesanan masuk</h4>
@forelse ($subs as $s)
  <div class="card mb-3">
    <div class="card-header bg-white d-flex justify-content-between"><span class="fw-semibold">{{ $s->order->number }} · {{ $s->order->recipient }}</span>@include('partials.badge', ['s' => $s->status])</div>
    <div class="card-body">
      <div class="small text-muted mb-2">{{ $s->order->address }} · {{ $s->order->phone }}</div>
      @foreach ($s->items as $it)<div class="d-flex justify-content-between"><span>{{ $it->name }} × {{ $it->qty }}</span><span>@rp($it->price * $it->qty)</span></div>@endforeach
      <hr class="my-2"><div class="d-flex justify-content-between small"><span>Komisi @rp($s->commission)</span><strong>Subtotal @rp($s->subtotal)</strong></div>
      @if ($s->status === 'processing')
        <form method="POST" action="{{ route('seller.orders.ship', $s) }}" class="input-group mt-3">@csrf
          <input name="tracking_no" class="form-control" placeholder="Nomor resi" required><button class="btn btn-primary">Tandai dikirim</button></form>
      @elseif ($s->status === 'unpaid')<div class="small text-warning mt-2">Menunggu pembayaran pembeli.</div>
      @elseif ($s->tracking_no)<div class="small mt-2">Resi: <strong>{{ $s->tracking_no }}</strong></div>@endif
    </div>
  </div>
@empty<p class="text-muted text-center py-4">Belum ada pesanan.</p>@endforelse
{{ $subs->links() }}
@endsection
