@extends('layouts.panel')
@section('title', 'Pesanan')
@section('panel')
<h4 class="mb-3">Semua pesanan</h4>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Nomor</th><th>Pembeli</th><th>Total</th><th>Sub-pesanan per toko</th></tr></thead><tbody>
  @foreach ($orders as $o)
    <tr><td>{{ $o->number }}<div class="small text-muted">{{ $o->created_at->format('d M Y') }}</div></td><td>{{ $o->user->name }}</td><td>@rp($o->total)</td>
      <td>@foreach ($o->subOrders as $s)<div class="small">{{ $s->store->name }}: @rp($s->subtotal) @include('partials.badge', ['s' => $s->status])</div>@endforeach</td></tr>
  @endforeach
</tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
