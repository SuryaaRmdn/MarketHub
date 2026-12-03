<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'MarketHub')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/markethub.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-mh sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-shop"></i> MarketHub</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <form class="d-flex flex-grow-1 my-2 my-lg-0 mx-lg-4" action="{{ route('catalog') }}">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari produk atau toko">
      </form>
      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Katalog</a></li>
        @auth
          @if (auth()->user()->role === 'buyer')
            <li class="nav-item"><a class="nav-link" href="{{ route('cart') }}"><i class="bi bi-cart3"></i> Keranjang
              @if ($cartCount)<span class="badge bg-primary">{{ $cartCount }}</span>@endif</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('orders') }}">Pesanan</a></li>
          @elseif (auth()->user()->role === 'seller')
            <li class="nav-item"><a class="nav-link" href="{{ route('seller.dashboard') }}">Panel Toko</a></li>
          @else
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
          @endif
          <li class="nav-item"><form method="POST" action="{{ route('logout') }}">@csrf
            <button class="btn btn-outline-light btn-sm">Keluar ({{ Str::words(auth()->user()->name, 1, '') }})</button></form></li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
  @foreach (['success' => 'success', 'error' => 'danger'] as $key => $cls)
    @if (session($key))<div class="alert alert-{{ $cls }}">{{ session($key) }}</div>@endif
  @endforeach
  @if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  @yield('content')
</main>

<footer class="py-4 text-center text-muted small">&copy; {{ date('Y') }} MarketHub · Marketplace multi-vendor</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Form dengan data-confirm meminta konfirmasi lebih dulu.
  document.addEventListener('submit', e => {
    const msg = e.target.dataset.confirm;
    if (!msg || e.target.dataset.ok) return;
    e.preventDefault();
    Swal.fire({ title: msg, icon: 'question', showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Batal' })
      .then(r => { if (r.isConfirmed) { e.target.dataset.ok = 1; e.target.submit(); } });
  });
</script>
@stack('scripts')
</body>
</html>
