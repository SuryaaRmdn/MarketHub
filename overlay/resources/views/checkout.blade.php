@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h4 class="mb-3">Checkout</h4>
<form method="POST" action="{{ route('checkout.place') }}" class="row g-4">@csrf
  @foreach ($items as $i)<input type="hidden" name="items[]" value="{{ $i->id }}">@endforeach
  <div class="col-lg-7">
    <div class="card card-body mb-3"><h6>Alamat penerima</h6>
      <input name="recipient" value="{{ old('recipient', auth()->user()->name) }}" class="form-control mb-2" placeholder="Nama penerima" required>
      <input name="phone" value="{{ old('phone') }}" class="form-control mb-2" placeholder="Nomor telepon" required>
      <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap" required>{{ old('address') }}</textarea></div>
    <div class="card card-body mb-3"><h6>Pengiriman (tarif per toko)</h6>
      @foreach ($shipping as $key => $s)
        <label class="form-check mb-1"><input class="form-check-input ship" type="radio" name="shipping" value="{{ $key }}" data-price="{{ $s['price'] }}" @checked(old('shipping', 'reguler') === $key)>
          <span class="form-check-label">{{ $s['label'] }} — @rp($s['price'])</span></label>
      @endforeach</div>
    <div class="card card-body"><h6>Pembayaran</h6>
      @foreach (['transfer' => 'Transfer bank (simulasi)', 'ewallet' => 'E-wallet (simulasi)', 'cod' => 'Bayar di tempat'] as $k => $l)
        <label class="form-check mb-1"><input class="form-check-input" type="radio" name="payment" value="{{ $k }}" @checked(old('payment', 'transfer') === $k)>
          <span class="form-check-label">{{ $l }}</span></label>
      @endforeach</div>
  </div>
  <div class="col-lg-5"><div class="card card-body">
    <h6>Ringkasan</h6>
    @foreach ($groups as $storeName => $list)
      <div class="fw-semibold mt-2">{{ $storeName }}</div>
      @foreach ($list as $i)<div class="d-flex justify-content-between small"><span>{{ $i->product->name }} × {{ $i->qty }}</span><span>@rp($i->product->price * $i->qty)</span></div>@endforeach
    @endforeach
    <hr>
    @php $subtotal = $items->sum(fn ($i) => $i->product->price * $i->qty); @endphp
    <div class="d-flex justify-content-between"><span>Subtotal</span><span>@rp($subtotal)</span></div>
    <div class="d-flex justify-content-between"><span>Ongkir ({{ $groups->count() }} toko)</span><span id="ship">-</span></div>
    <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span id="total">-</span></div>
    <button class="btn btn-primary mt-3">Buat pesanan</button>
    <small class="text-muted mt-2">Total final dihitung ulang oleh server saat pesanan dibuat.</small>
  </div></div>
</form>
@push('scripts')
<script>
  const sub = {{ $subtotal }}, stores = {{ $groups->count() }}, fmt = n => 'Rp ' + n.toLocaleString('id-ID');
  const update = () => {
    const ship = document.querySelector('.ship:checked').dataset.price * stores;
    document.getElementById('ship').textContent = fmt(ship);
    document.getElementById('total').textContent = fmt(sub + ship);
  };
  document.querySelectorAll('.ship').forEach(r => r.addEventListener('change', update)); update();
</script>
@endpush
@endsection
