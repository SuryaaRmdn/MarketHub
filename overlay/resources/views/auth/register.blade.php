@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="card mx-auto" style="max-width:460px"><div class="card-body p-4">
  <h4 class="mb-3">Buat akun</h4>
  <form method="POST" action="{{ route('register') }}">@csrf
    <label class="form-label">Daftar sebagai</label>
    <select name="role" id="role" class="form-select mb-3">
      <option value="buyer" @selected(old('role') === 'buyer')>Pembeli</option>
      <option value="seller" @selected(old('role') === 'seller')>Penjual (buka toko)</option>
    </select>
    <div id="storeBox" class="mb-3 d-none"><label class="form-label">Nama toko</label>
      <input name="store_name" value="{{ old('store_name') }}" class="form-control"></div>
    <label class="form-label">Nama</label><input name="name" value="{{ old('name') }}" class="form-control mb-3" required>
    <label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required>
    <label class="form-label">Kata sandi (min. 6)</label><input type="password" name="password" class="form-control mb-3" required>
    <label class="form-label">Ulangi kata sandi</label><input type="password" name="password_confirmation" class="form-control mb-3" required>
    <button class="btn btn-primary w-100">Daftar</button>
  </form>
</div></div>
@push('scripts')
<script>
  const role = document.getElementById('role'), box = document.getElementById('storeBox');
  const sync = () => box.classList.toggle('d-none', role.value !== 'seller');
  role.addEventListener('change', sync); sync();
</script>
@endpush
@endsection
