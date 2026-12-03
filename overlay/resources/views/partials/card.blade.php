<a href="{{ route('product', $p) }}" class="card product-card h-100 text-decoration-none">
  <div class="thumb">@if ($p->image_url)<img src="{{ $p->image_url }}" alt="{{ $p->name }}">@else<i class="bi bi-box-seam"></i>@endif</div>
  <div class="card-body">
    <div class="small text-muted">{{ $p->store->name }}</div>
    <div class="fw-semibold text-dark">{{ $p->name }}</div>
    <div class="price">@rp($p->price)</div>
    <div class="small text-muted">
      @if ($p->rating)<i class="bi bi-star-fill text-warning"></i> {{ number_format($p->rating, 1) }} ·@endif
      {{ $p->stock > 0 ? 'Stok ' . $p->stock : 'Stok habis' }}
    </div>
  </div>
</a>
