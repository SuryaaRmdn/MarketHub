@php
  $map = [
    'unpaid' => ['Menunggu pembayaran', 'warning'], 'processing' => ['Diproses', 'info'], 'shipped' => ['Dikirim', 'primary'],
    'done' => ['Selesai', 'success'], 'cancelled' => ['Dibatalkan', 'danger'], 'pending' => ['Menunggu moderasi', 'warning'],
    'active' => ['Aktif', 'success'], 'rejected' => ['Ditolak', 'danger'], 'inactive' => ['Nonaktif', 'secondary'],
    'approved' => ['Disetujui', 'success'], 'paid' => ['Lunas', 'success'], 'cod' => ['Bayar di tempat', 'info'],
  ];
  [$label, $color] = $map[$s] ?? [$s, 'secondary'];
@endphp
<span class="badge text-bg-{{ $color }}">{{ $label }}</span>
