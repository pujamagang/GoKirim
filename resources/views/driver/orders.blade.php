@extends('layouts.driver')
@section('page_title', 'Order Masuk')
@section('content')

<style>
  /* ─── BASE ─────────────────────────────────────── */
  .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
  .page-header h1 { font-size:22px; font-weight:800; letter-spacing:-0.4px; }
  .page-header p  { font-size:13px; color:var(--text-muted); margin-top:3px; }

  /* ─── TABS ──────────────────────────────────────── */
  .tab-bar { display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap; }
  .tab-btn {
    padding:8px 18px; border-radius:10px; border:1.5px solid var(--border);
    background:#fff; font-family:'Plus Jakarta Sans',sans-serif;
    font-size:13px; font-weight:700; color:var(--text-muted);
    cursor:pointer; transition:all .15s;
  }
  .tab-btn.active { background:var(--green-500); color:#fff; border-color:var(--green-500); box-shadow:0 3px 8px rgba(22,163,74,.25); }
  .tab-btn:hover:not(.active) { background:var(--bg-base); }

  /* ─── GRID ──────────────────────────────────────── */
  .orders-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:16px; }

  /* ─── CARD ──────────────────────────────────────── */
  .order-card {
    background:#fff; border:1.5px solid var(--border);
    border-radius:var(--radius); box-shadow:var(--shadow-sm);
    overflow:hidden; transition:transform .2s, box-shadow .2s;
  }
  .order-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-lg); }
  .order-card-stripe { height:4px; }
  .stripe-pending   { background:linear-gradient(90deg,#3B82F6,#60A5FA); }
  .stripe-diproses  { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
  .stripe-selesai   { background:linear-gradient(90deg,#22C55E,#4ADE80); }

  .order-card-body { padding:18px; }
  .order-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px; }
  .order-resi { font-weight:800; font-size:13px; color:var(--green-700); font-family:monospace; }
  .order-time { font-size:11px; color:var(--text-muted); margin-top:2px; }

  /* ─── BADGES ────────────────────────────────────── */
  .status-badge { display:inline-block; padding:4px 11px; border-radius:100px; font-size:11px; font-weight:700; }
  .s-pending  { background:#EFF6FF; color:#2563EB; }
  .s-diproses { background:#FFFBEB; color:#D97706; }
  .s-selesai  { background:#F0FDF4; color:var(--green-700); border:1px solid var(--green-100); }
  .s-batal    { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  /* ─── CUSTOMER ROW ──────────────────────────────── */
  .customer-row { display:flex; align-items:center; gap:8px; margin-bottom:12px; }
  .cust-avatar {
    width:28px; height:28px; border-radius:50%; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
    font-size:11px; font-weight:800; color:#fff; overflow:hidden;
  }
  .cust-avatar img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
  .cust-avatar .av-i {
    width:100%; height:100%;
    background:linear-gradient(135deg,var(--green-500),var(--green-700));
    display:flex; align-items:center; justify-content:center;
    font-size:11px; font-weight:800; color:#fff;
  }
  .cust-name { font-size:13px; font-weight:600; color:var(--text-main); }
  .cust-link { text-decoration:none; color:inherit; }
  .cust-link:hover .cust-name { color:var(--green-600); text-decoration:underline; }

  /* ─── ROUTE ─────────────────────────────────────── */
  .route-box { background:var(--bg-base); border-radius:10px; padding:12px; margin-bottom:14px; }
  .route-item { display:flex; align-items:flex-start; gap:8px; font-size:12.5px; color:var(--text-main); line-height:1.45; }
  .route-item + .route-item { margin-top:6px; }
  .route-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-top:4px; }
  .route-dot.pickup { background:#3B82F6; }
  .route-dot.dest   { background:#EF4444; }

  /* ─── META CHIPS ────────────────────────────────── */
  .order-meta { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px; }
  .meta-chip {
    font-size:11px; font-weight:700; padding:3px 9px;
    border-radius:100px; background:var(--bg-base);
    border:1px solid var(--border); color:var(--text-muted);
  }

  /* ─── FOOTER ────────────────────────────────────── */
  .order-footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; }
  .order-price  { font-weight:800; font-size:15px; color:var(--green-700); }
  .btn-group    { display:flex; gap:6px; flex-wrap:wrap; }

  /* ─── BUTTONS ───────────────────────────────────── */
  .btn-accept {
    display:inline-flex; align-items:center; gap:5px;
    background:linear-gradient(135deg,var(--green-500),var(--green-700));
    color:#fff; border:none; border-radius:8px; padding:7px 14px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700;
    cursor:pointer; box-shadow:0 3px 8px rgba(22,163,74,.28); transition:transform .15s;
  }
  .btn-accept:hover { transform:translateY(-1px); }
  .btn-reject {
    display:inline-flex; align-items:center; gap:5px;
    background:#FEF2F2; color:#DC2626; border:1.5px solid #FECACA;
    border-radius:8px; padding:6px 12px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700;
    cursor:pointer; transition:background .15s;
  }
  .btn-reject:hover { background:#FEE2E2; }
  .btn-complete {
    display:inline-flex; align-items:center; gap:5px;
    background:linear-gradient(135deg,#3B82F6,#2563EB);
    color:#fff; border:none; border-radius:8px; padding:7px 14px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700;
    cursor:pointer; box-shadow:0 3px 8px rgba(59,130,246,.28); transition:transform .15s;
  }
  .btn-complete:hover { transform:translateY(-1px); }

  /* ─── EMPTY STATE ───────────────────────────────── */
  .empty-state { grid-column:1/-1; text-align:center; padding:60px 20px; color:var(--text-muted); }
  .empty-state .icon { font-size:48px; margin-bottom:14px; }

  /* ─── ALERT ─────────────────────────────────────── */
  .alert-success {
    background:var(--green-50); border:1.5px solid var(--green-100);
    border-radius:10px; padding:12px 16px; margin-bottom:20px;
    font-size:13px; font-weight:600; color:var(--green-700);
    display:flex; align-items:center; gap:8px;
  }

  /* ─── ANIMATIONS ────────────────────────────────── */
  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }


</style>

{{-- ── ALERT ── --}}
@if(session('success'))
<div class="alert-success fade-in">✅ {{ session('success') }}</div>
@endif

{{-- ── PAGE HEADER ── --}}
<div class="page-header fade-in">
  <div>
    <h1>📦 Order Masuk</h1>
    <p>Terima dan kelola pesanan dari customer</p>
  </div>
</div>

{{-- ── TABS ── --}}
<div class="tab-bar fade-in">
  <button class="tab-btn active" onclick="filterOrders('pending', this)">
    ⏳ Pending ({{ $orders->where('status','pending')->count() }})
  </button>
  <button class="tab-btn" onclick="filterOrders('diproses', this)">
    🔄 Diproses ({{ $orders->where('status','diproses')->count() }})
  </button>
  <button class="tab-btn" onclick="filterOrders('all', this)">
    📋 Semua ({{ $orders->count() }})
  </button>
</div>

{{-- ── ORDER CARDS ── --}}
<div class="orders-grid" id="ordersGrid">
  @forelse($orders->whereIn('status',['pending','diproses']) as $order)
  @php $st = strtolower($order->status); @endphp

  <div class="order-card fade-in" data-status="{{ $st }}" style="animation-delay:{{ $loop->index * 60 }}ms">
    <div class="order-card-stripe stripe-{{ $st }}"></div>
    <div class="order-card-body">

      {{-- HEAD --}}
      <div class="order-head">
        <div>
          <div class="order-resi">{{ $order->resi ?? '#'.str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
          <div class="order-time">{{ $order->created_at->diffForHumans() }}</div>
        </div>
        @if($st === 'pending')
          <span class="status-badge s-pending">⏳ Pending</span>
        @elseif($st === 'diproses')
          <span class="status-badge s-diproses">🔄 Diproses</span>
        @endif
      </div>

      {{-- CUSTOMER --}}
      <div class="customer-row">
        <a href="{{ route('driver.profil.publik', $order->user_id ?? 0) }}"
           class="cust-link" style="display:flex;align-items:center;gap:8px">
          <div class="cust-avatar">
            @if($order->user?->photo)
              <img src="{{ asset('storage/'.$order->user->photo) }}" alt="foto">
            @else
              <div class="av-i">{{ strtoupper(substr($order->user->name ?? 'C', 0, 1)) }}</div>
            @endif
          </div>
          <span class="cust-name">{{ $order->user->name ?? 'Customer' }}</span>
        </a>
      </div>

      {{-- ROUTE --}}
      <div class="route-box">
        <div class="route-item">
          <div class="route-dot pickup"></div>
          <span>{{ $order->pickup_location ?? $order->alamat_pickup ?? '—' }}</span>
        </div>
        <div class="route-item">
          <div class="route-dot dest"></div>
          <span>{{ $order->destination ?? $order->alamat_tujuan ?? '—' }}</span>
        </div>
      </div>

      {{-- META --}}
      <div class="order-meta">
        @if($order->payment_method)
          <span class="meta-chip">💳 {{ ucfirst($order->payment_method) }}</span>
        @endif
        @if($order->weight ?? $order->berat)
          <span class="meta-chip">⚖️ {{ $order->weight ?? $order->berat }} kg</span>
        @endif
        @if($order->distance ?? null)
          <span class="meta-chip">📍 {{ $order->distance }} km</span>
        @endif
      </div>

      {{-- FOOTER --}}
      <div class="order-footer">
        <span class="order-price">Rp {{ number_format($order->price ?? $order->harga ?? 0) }}</span>
        <div class="btn-group">

          @if($st === 'pending')
            <form method="POST" action="{{ route('driver.accept', $order->id) }}">@csrf
              <button type="submit" class="btn-accept">✅ Terima</button>
            </form>
            <form method="POST" action="{{ route('driver.reject', $order->id) }}">@csrf
              <button type="submit" class="btn-reject"
                onclick="return confirm('Yakin tolak order ini?')">❌ Tolak</button>
            </form>

          @elseif($st === 'diproses')
            @if(isset($order->payment_method) && in_array($order->payment_method, ['transfer','ewallet','qris']) && !$order->payment_confirmed)
              <form method="POST" action="{{ route('driver.konfirmasi-bayar', $order->id) }}">@csrf
                <button type="submit" class="btn-accept" style="background:linear-gradient(135deg,#F59E0B,#D97706)">
                  💳 Konfirmasi Bayar
                </button>
              </form>
            @endif
            <form method="POST" action="{{ route('driver.complete', $order->id) }}">@csrf
              <button type="submit" class="btn-complete"
                onclick="return confirm('Tandai order ini sebagai selesai?')">🏁 Selesaikan</button>
            </form>
          @endif

        </div>
      </div>

    </div>
  </div>
  @empty
  <div class="empty-state">
    <div class="icon">📭</div>
    <p style="font-size:14px;font-weight:700;color:var(--text-main)">Tidak ada order aktif</p>
    <p style="font-size:13px;margin-top:4px">Pastikan status Anda Online untuk menerima order baru</p>
  </div>
  @endforelse
</div>

@section('scripts')
<script>
  /* ─── FILTER TABS ───────────────────────────────── */
  function filterOrders(status, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.order-card').forEach(card => {
      card.style.display = (status === 'all' || card.dataset.status === status) ? '' : 'none';
    });
  }
  filterOrders('pending', document.querySelector('.tab-btn'));
</script>
@endsection
@endsection