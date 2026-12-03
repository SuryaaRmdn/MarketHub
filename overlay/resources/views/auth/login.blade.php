@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="card mx-auto" style="max-width:420px"><div class="card-body p-4">
  <h4 class="mb-3">Masuk ke MarketHub</h4>
  <form method="POST" action="{{ route('login') }}">@csrf
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required autofocus>
    <label class="form-label">Kata sandi</label>
    <input type="password" name="password" class="form-control mb-3" required>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rm"><label class="form-check-label" for="rm">Ingat saya</label></div>
    <button class="btn btn-primary w-100">Masuk</button>
  </form>
  <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div></div>
@endsection
