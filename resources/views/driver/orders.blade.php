@extends('layouts.driver')
@section('page_title', 'Order Masuk')
@section('content')

<style>
  .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
  .page-header h1 { font-size:22px; font-weight:800; letter-spacing:-0.4px; }
  .page-header p  { font-size:13px; color:var(--text-muted); margin-top:3px; }

  .tab-bar { display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap; }
  .tab-btn { padding:8px 18px; border-radius:10px; border:1.5px solid var(--border); background:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; color:var(--text-muted); cursor:pointer; transition:all .15s; }
  .tab-btn.active { background:var(--green-500); color:#fff; border-color:var(--green-500); box-shadow:0 3px 8px rgba(22,163,74,.25); }
  .tab-btn:hover:not(.active) { background:var(--bg-base); }

  .orders-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:16px; }

  .order-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; transition:transform .2s, box-shadow .2s; }
  .order-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-lg); }
  .order-card-stripe { height:4px; }
  .stripe-pending   { background:linear-gradient(90deg,#3B82F6,#60A5FA); }
  .stripe-diproses  { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
  .stripe-selesai   { background:linear-gradient(90deg,#22C55E,#4ADE80); }

  .order-card-body { padding:18px; }
  .order-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px; }
  .order-resi { font-weight:800; font-size:13px; color:var(--green-700); font-family:monospace; }
  .order-time { font-size:11px; color:var(--text-muted); margin-top:2px; }

  .status-badge { display:inline-block; padding:4px 11px; border-radius:100px; font-size:11px; font-weight:700; }
  .s-pending  { background:#EFF6FF; color:#2563EB; }
  .s-diproses { background:#FFFBEB; color:#D97706; }
  .s-selesai  { background:#F0FDF4; color:var(--green-700); border:1px solid var(--green-100); }
  .s-batal    { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .customer-row { display:flex; align-items:center; gap:8px; margin-bottom:12px; }
  .cust-avatar { width:28px; height:28px; border-radius:50%; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#fff; overflow:hidden; }
  .cust-avatar img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
  .cust-avatar .av-i { width:100%; height:100%; background:linear-gradient(135deg,var(--green-500),var(--green-700)); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#fff; }
  .cust-name { font-size:13px; font-weight:600; color:var(--text-main); }

  .route-box { background:var(--bg-base); border-radius:10px; padding:12px; margin-bottom:14px; }
  .route-item { display:flex; align-items:flex-start; gap:8px; font-size:12.5px; color:var(--text-main); line-height:1.45; }
  .route-item + .route-item { margin-top:6px; }
  .route-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-top:4px; }
  .route-dot.pickup { background:#3B82F6; }
  .route-dot.dest   { background:#EF4444; }

  .order-meta { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px; }
  .meta-chip { font-size:11px; font-weight:700; padding:3px 9px; border-radius:100px; background:var(--bg-base); border:1px solid var(--border); color:var(--text-muted); }

  .order-footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; }
  .order-price  { font-weight:800; font-size:15px; color:var(--green-700); }
  .btn-group    { display:flex; gap:6px; flex-wrap:wrap; }

  .btn-accept { display:inline-flex; align-items:center; gap:5px; background:linear-gradient(135deg,var(--green-500),var(--green-700)); color:#fff; border:none; border-radius:8px; padding:7px 14px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; box-shadow:0 3px 8px rgba(22,163,74,.28); transition:transform .15s; }
  .btn-accept:hover { transform:translateY(-1px); }
  .btn-reject { display:inline-flex; align-items:center; gap:5px; background:#FEF2F2; color:#DC2626; border:1.5px solid #FECACA; border-radius:8px; padding:6px 12px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; transition:background .15s; }
  .btn-reject:hover { background:#FEE2E2; }
  .btn-complete { display:inline-flex; align-items:center; gap:5px; background:linear-gradient(135deg,#3B82F6,#2563EB); color:#fff; border:none; border-radius:8px; padding:7px 14px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; box-shadow:0 3px 8px rgba(59,130,246,.28); transition:transform .15s; }
  .btn-complete:hover { transform:translateY(-1px); }
  .btn-detail-card { display:inline-flex; align-items:center; gap:5px; background:var(--bg-base); color:var(--text-muted); border:1.5px solid var(--border); border-radius:8px; padding:6px 12px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; transition:all .15s; }
  .btn-detail-card:hover { background:var(--green-100); color:var(--green-700); border-color:var(--green-500); }

  .empty-state { grid-column:1/-1; text-align:center; padding:60px 20px; color:var(--text-muted); }
  .empty-state .icon { font-size:48px; margin-bottom:14px; }

  .alert-success { background:var(--green-50); border:1.5px solid var(--green-100); border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:13px; font-weight:600; color:var(--green-700); display:flex; align-items:center; gap:8px; }

  /* ══════════════════════════════════
     MODAL DETAIL ORDER
  ══════════════════════════════════ */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; align-items:center; justify-content:center; backdrop-filter:blur(4px); }
  .modal-overlay.open { display:flex; }
  .modal-box { background:#fff; border-radius:20px; max-width:520px; width:94%; max-height:92vh; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 24px 72px rgba(0,0,0,.22); animation:popIn .25s cubic-bezier(.34,1.56,.64,1) forwards; }
  @keyframes popIn { from{opacity:0;transform:scale(.92) translateY(16px);} to{opacity:1;transform:scale(1) translateY(0);} }

  .modal-header { display:flex; align-items:center; justify-content:space-between; padding:18px 22px; border-bottom:1.5px solid var(--border); background:var(--bg-base); flex-shrink:0; }
  .modal-header h2 { font-size:16px; font-weight:800; }
  .modal-header span { font-size:12px; color:var(--green-700); background:var(--green-100); padding:2px 9px; border-radius:100px; font-weight:700; margin-left:8px; }
  .modal-close { width:30px; height:30px; border-radius:50%; border:none; background:transparent; font-size:16px; cursor:pointer; color:var(--text-muted); display:flex; align-items:center; justify-content:center; transition:background .15s; }
  .modal-close:hover { background:var(--green-100); }

  .modal-body { padding:20px 22px; overflow-y:auto; flex:1; }

  /* Resi hero */
  .modal-resi-hero { background:linear-gradient(135deg,var(--green-600),var(--green-800)); border-radius:12px; padding:16px 18px; color:#fff; margin-bottom:16px; position:relative; overflow:hidden; }
  .modal-resi-hero::after { content:'🚚'; position:absolute; right:14px; top:50%; transform:translateY(-50%); font-size:44px; opacity:.15; }
  .modal-resi-code { font-size:18px; font-weight:800; font-family:monospace; margin-bottom:6px; }
  .modal-resi-meta { font-size:12px; opacity:.8; display:flex; gap:12px; flex-wrap:wrap; }

  /* Info rows */
  .modal-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
  .modal-info-item { background:var(--bg-base); border:1.5px solid var(--border); border-radius:10px; padding:10px 12px; }
  .modal-info-label { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:var(--text-muted); margin-bottom:4px; }
  .modal-info-value { font-size:13px; font-weight:700; color:var(--text-main); }
  .modal-info-value.green { color:var(--green-700); font-size:15px; }

  /* Route */
  .modal-route { background:var(--bg-base); border:1.5px solid var(--border); border-radius:12px; padding:14px; margin-bottom:14px; }
  .modal-route-item { display:flex; align-items:flex-start; gap:10px; font-size:13px; }
  .modal-route-item + .modal-route-item { margin-top:10px; }
  .modal-route-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; margin-top:3px; }
  .modal-route-dot.pickup { background:#3B82F6; }
  .modal-route-dot.dest   { background:#EF4444; }
  .modal-route-line { width:2px; height:16px; background:var(--border); margin-left:4px; margin-top:2px; }

  /* Customer card */
  .modal-customer { display:flex; align-items:center; gap:12px; background:var(--bg-base); border:1.5px solid var(--border); border-radius:12px; padding:12px 14px; margin-bottom:14px; }
  .modal-cust-av { width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,var(--green-500),var(--green-700)); display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:800; color:#fff; flex-shrink:0; }
  .modal-cust-name { font-size:14px; font-weight:700; }
  .modal-cust-sub  { font-size:11.5px; color:var(--text-muted); margin-top:2px; }

  /* Bukti pembayaran */
  .modal-proof-section { background:#F8FAFF; border:1.5px solid #DBEAFE; border-radius:12px; padding:14px; margin-bottom:14px; }
  .modal-proof-title { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:#1D4ED8; margin-bottom:10px; }
  .proof-img-wrap { width:100%; border-radius:8px; overflow:hidden; border:2px solid #BFDBFE; cursor:zoom-in; margin-bottom:8px; }
  .proof-img-wrap img { width:100%; max-height:180px; object-fit:contain; display:block; background:#fff; }
  .proof-pdf-wrap { display:flex; align-items:center; gap:10px; background:#fff; border:1.5px solid #BFDBFE; border-radius:8px; padding:12px; }
  .proof-empty { text-align:center; padding:16px; background:#fff; border-radius:8px; border:1.5px dashed #CBD5E1; }
  .proof-status-badge { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:100px; font-size:11.5px; font-weight:700; margin-bottom:8px; }
  .psb-menunggu { background:#EFF6FF; color:#1D4ED8; border:1px solid #BFDBFE; }
  .psb-lunas    { background:#ECFDF5; color:#15803D; border:1px solid #A7F3D0; }
  .psb-ditolak  { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }
  .psb-tidak    { background:#F3F4F6; color:#6B7280; border:1px solid #E5E7EB; }

  .modal-footer { padding:14px 22px; border-top:1.5px solid var(--border); display:flex; gap:8px; flex-shrink:0; flex-wrap:wrap; }
  .modal-btn-close { flex:1; min-width:100px; padding:10px; background:var(--bg-base); color:var(--text-muted); border:1.5px solid var(--border); border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; transition:all .15s; }
  .modal-btn-close:hover { background:var(--green-100); color:var(--green-700); }
  .modal-btn-accept { flex:2; min-width:140px; padding:10px; background:linear-gradient(135deg,var(--green-500),var(--green-700)); color:#fff; border:none; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(22,163,74,.25); transition:transform .15s; }
  .modal-btn-accept:hover { transform:translateY(-1px); }
  .modal-btn-complete { flex:2; min-width:140px; padding:10px; background:linear-gradient(135deg,#3B82F6,#2563EB); color:#fff; border:none; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; box-shadow:0 3px 10px rgba(59,130,246,.25); transition:transform .15s; }
  .modal-btn-complete:hover { transform:translateY(-1px); }
  .modal-btn-reject { flex:1; min-width:100px; padding:10px; background:#FEF2F2; color:#DC2626; border:1.5px solid #FECACA; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; transition:background .15s; }
  .modal-btn-reject:hover { background:#FEE2E2; }

  /* Lightbox */
  .lightbox-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.92); z-index:99999; align-items:center; justify-content:center; }
  .lightbox-overlay.active { display:flex; }
  .lightbox-inner { position:relative; max-width:90vw; }
  .lightbox-inner img { max-width:90vw; max-height:85vh; border-radius:10px; display:block; }
  .lightbox-close { position:absolute; top:-12px; right:-12px; width:28px; height:28px; border-radius:50%; background:#fff; border:none; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; }

  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
</style>

@if(session('success'))
<div class="alert-success fade-in">✅ {{ session('success') }}</div>
@endif

<div class="page-header fade-in">
  <div>
    <h1>📦 Order Masuk</h1>
    <p>Terima dan kelola pesanan dari customer</p>
  </div>
</div>

<div class="tab-bar fade-in">
  <button class="tab-btn active" onclick="filterOrders('pending', this)">
    ⏳ Pending ({{ $orders->where('status','pending')->count() }})
  </button>
  <button class="tab-btn" onclick="filterOrders('diproses', this)">
    🔄 Diproses ({{ $orders->where('status','diproses')->count() }})
  </button>
  <button class="tab-btn" onclick="filterOrders('selesai', this)">
    ✅ Selesai ({{ $orders->where('status','selesai')->count() }})
  </button>
</div>

<div class="orders-grid" id="ordersGrid">
  @forelse($orders->whereIn('status',['pending','diproses','selesai']) as $order)
  @php
    $st          = strtolower($order->status);
    $proofPath   = $order->payment?->bukti_pembayaran;
    $proofExt    = $proofPath ? strtolower(pathinfo($proofPath, PATHINFO_EXTENSION)) : null;
    $proofUrl    = $proofPath ? asset('storage/' . $proofPath) : null;
    $proofStatus = $order->payment?->status ?? null;
    $proofUploadedAt = $order->payment?->payment_proof_uploaded_at?->format('d M Y, H:i') ?? null;
  @endphp

  <div class="order-card fade-in" data-status="{{ $st }}" style="animation-delay:{{ $loop->index * 60 }}ms">
    <div class="order-card-stripe stripe-{{ $st }}"></div>
    <div class="order-card-body">

      <div class="order-head">
        <div>
          <div class="order-resi">{{ $order->resi ?? '#'.str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
          <div class="order-time">{{ $order->created_at->diffForHumans() }}</div>
        </div>
        @if($st === 'pending')
          <span class="status-badge s-pending">⏳ Pending</span>
        @elseif($st === 'diproses')
          <span class="status-badge s-diproses">🔄 Diproses</span>
        @elseif($st === 'selesai')
          <span class="status-badge s-selesai">✅ Selesai</span>
        @endif
      </div>

      <div class="customer-row">
        <div class="cust-avatar">
          @if($order->user?->photo)
            <img src="{{ asset('storage/'.$order->user->photo) }}" alt="foto">
          @else
            <div class="av-i">{{ strtoupper(substr($order->user->name ?? 'C', 0, 1)) }}</div>
          @endif
        </div>
        <span class="cust-name">{{ $order->user->name ?? 'Customer' }}</span>
      </div>

      <div class="route-box">
        <div class="route-item">
          <div class="route-dot pickup"></div>
          <span>{{ $order->pickup_location ?? '—' }}</span>
        </div>
        <div class="route-item">
          <div class="route-dot dest"></div>
          <span>{{ $order->destination ?? '—' }}</span>
        </div>
      </div>

      <div class="order-meta">
        @if($order->payment_method)
          <span class="meta-chip">💳 {{ ucfirst($order->payment_method) }}</span>
        @endif
        @if($order->distance)
          <span class="meta-chip">📍 {{ $order->distance }} km</span>
        @endif
        @if($proofPath)
          <span class="meta-chip" style="background:#EFF6FF;color:#1D4ED8;border-color:#BFDBFE;">📎 Ada Bukti</span>
        @endif
      </div>

      <div class="order-footer">
        <span class="order-price">Rp {{ number_format($order->price ?? 0) }}</span>
        <div class="btn-group">
          {{-- Tombol Detail --}}
          <button class="btn-detail-card" onclick="openModal({{ $order->id }})">👁️ Detail</button>

          @if($st === 'pending')
            <form method="POST" action="{{ route('driver.accept', $order->id) }}">@csrf
              <button type="submit" class="btn-accept">✅ Terima</button>
            </form>
            <form method="POST" action="{{ route('driver.reject', $order->id) }}">@csrf
              <button type="submit" class="btn-reject" onclick="return confirm('Yakin tolak order ini?')">❌ Tolak</button>
            </form>
          @elseif($st === 'diproses')
            @if(in_array($order->payment_method, ['transfer','ewallet','qris']) && !$order->payment_confirmed)
              <form method="POST" action="{{ route('driver.konfirmasi-bayar', $order->id) }}">@csrf
                <button type="submit" class="btn-accept" style="background:linear-gradient(135deg,#F59E0B,#D97706)">
                  💳 Konfirmasi Bayar
                </button>
              </form>
            @endif
            <form method="POST" action="{{ route('driver.complete', $order->id) }}">@csrf
              <button type="submit" class="btn-complete" onclick="return confirm('Tandai order ini sebagai selesai?')">🏁 Selesaikan</button>
            </form>
          @elseif($st === 'selesai')
            {{-- Order selesai: hanya tombol detail, tidak ada aksi lain --}}
            <span class="meta-chip" style="background:#F0FDF4;color:var(--green-700);border-color:var(--green-100);font-size:12px;padding:5px 10px;">🏁 Order Selesai</span>
          @endif
        </div>
      </div>

    </div>
  </div>

  {{-- Data modal disimpan sebagai JSON --}}
  <script>
    window._orderData = window._orderData || {};
    window._orderData[{{ $order->id }}] = {
      id:           {{ $order->id }},
      resi:         "{{ $order->resi ?? '#'.str_pad($order->id,5,'0',STR_PAD_LEFT) }}",
      status:       "{{ $st }}",
      custName:     "{{ addslashes($order->user->name ?? 'Customer') }}",
      custPhone:    "{{ $order->user->phone ?? '-' }}",
      pickup:       "{{ addslashes($order->pickup_location ?? '—') }}",
      destination:  "{{ addslashes($order->destination ?? '—') }}",
      price:        "Rp {{ number_format($order->price ?? 0) }}",
      method:       "{{ ucfirst($order->payment_method ?? '-') }}",
      distance:     "{{ $order->distance ? $order->distance.' km' : '-' }}",
      date:         "{{ $order->created_at->format('d M Y, H:i') }}",
      serviceType:  "{{ $order->service_type === 'kirim_barang' ? '📦 Kirim Barang' : '👥 Antar Orang' }}",
      itemName:     "{{ addslashes($order->item_name ?? '') }}",
      receiverName: "{{ addslashes($order->receiver_name ?? '') }}",
      notes:        "{{ addslashes($order->notes ?? '') }}",
      proofUrl:     "{{ $proofUrl ?? '' }}",
      proofExt:     "{{ $proofExt ?? '' }}",
      proofStatus:  "{{ $proofStatus ?? '' }}",
      proofUploadedAt: "{{ $proofUploadedAt ?? '' }}",
      acceptUrl:    "{{ route('driver.accept', $order->id) }}",
      rejectUrl:    "{{ route('driver.reject', $order->id) }}",
      completeUrl:  "{{ route('driver.complete', $order->id) }}",
      bayarUrl:     "{{ route('driver.konfirmasi-bayar', $order->id) }}",
      paymentConfirmed: {{ $order->payment_confirmed ? 'true' : 'false' }},
    };
  </script>

  @empty
  <div class="empty-state">
    <div class="icon">📭</div>
    <p style="font-size:14px;font-weight:700;color:var(--text-main)">Tidak ada order aktif</p>
    <p style="font-size:13px;margin-top:4px">Pastikan status Anda Online untuk menerima order baru</p>
  </div>
  @endforelse
</div>


{{-- ══════════════════════════════════
     MODAL DETAIL ORDER
══════════════════════════════════ --}}
<div class="modal-overlay" id="orderModal" onclick="handleOverlay(event)">
  <div class="modal-box">

    <div class="modal-header">
      <div style="display:flex;align-items:center">
        <h2>📦 Detail Order</h2>
        <span id="mResi"></span>
      </div>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>

    <div class="modal-body">

      {{-- Resi Hero --}}
      <div class="modal-resi-hero">
        <div class="modal-resi-code" id="mResiCode"></div>
        <div class="modal-resi-meta">
          <span id="mDate"></span>
          <span id="mService"></span>
          <span id="mDistance"></span>
        </div>
      </div>

      {{-- Customer --}}
      <div class="modal-customer">
        <div class="modal-cust-av" id="mCustAv">C</div>
        <div>
          <div class="modal-cust-name" id="mCustName">-</div>
          <div class="modal-cust-sub" id="mCustPhone">-</div>
        </div>
      </div>

      {{-- Info Grid --}}
      <div class="modal-info-grid">
        <div class="modal-info-item">
          <div class="modal-info-label">Harga</div>
          <div class="modal-info-value green" id="mPrice">-</div>
        </div>
        <div class="modal-info-item">
          <div class="modal-info-label">Pembayaran</div>
          <div class="modal-info-value" id="mMethod">-</div>
        </div>
      </div>

      {{-- Item / Penerima (kirim barang) --}}
      <div id="mItemWrap" style="display:none">
        <div class="modal-info-grid">
          <div class="modal-info-item">
            <div class="modal-info-label">Nama Barang</div>
            <div class="modal-info-value" id="mItemName">-</div>
          </div>
          <div class="modal-info-item">
            <div class="modal-info-label">Penerima</div>
            <div class="modal-info-value" id="mReceiverName">-</div>
          </div>
        </div>
      </div>

      {{-- Route --}}
      <div class="modal-route">
        <div class="modal-route-item">
          <div class="modal-route-dot pickup"></div>
          <div>
            <div style="font-size:10px;font-weight:700;color:#3B82F6;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px">Penjemputan</div>
            <div id="mPickup" style="font-size:13px;font-weight:600"></div>
          </div>
        </div>
        <div style="display:flex;gap:0;margin-left:4px;margin:4px 0 4px 4px">
          <div class="modal-route-line"></div>
        </div>
        <div class="modal-route-item">
          <div class="modal-route-dot dest"></div>
          <div>
            <div style="font-size:10px;font-weight:700;color:#EF4444;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px">Tujuan</div>
            <div id="mDest" style="font-size:13px;font-weight:600"></div>
          </div>
        </div>
      </div>

      {{-- Catatan --}}
      <div id="mNotesWrap" style="display:none;margin-bottom:14px;">
        <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:10px 13px;font-size:12.5px;color:#92400E;">
          📝 <span id="mNotes"></span>
        </div>
      </div>

      {{-- Bukti Pembayaran --}}
      <div class="modal-proof-section">
        <div class="modal-proof-title">📎 Bukti Pembayaran</div>
        <div id="mProofStatusBadge" style="margin-bottom:8px;"></div>
        <div id="mProofUploadTime" style="font-size:11px;color:#64748B;margin-bottom:8px;display:none;">🕐 <span id="mProofUploadTimeText"></span></div>
        <div id="mProofContent"></div>
      </div>

    </div>

    <div class="modal-footer" id="mFooter">
      <button class="modal-btn-close" onclick="closeModal()">Tutup</button>
    </div>

  </div>
</div>

{{-- Lightbox --}}
<div class="lightbox-overlay" id="lightboxOverlay" onclick="closeLightbox()">
  <div class="lightbox-inner" onclick="event.stopPropagation()">
    <button class="lightbox-close" onclick="closeLightbox()">✕</button>
    <img src="" id="lightboxImg">
  </div>
</div>

@section('scripts')
<script>
  /* ── FILTER TABS ── */
  function filterOrders(status, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.order-card').forEach(card => {
      card.style.display = (card.dataset.status === status) ? '' : 'none';
    });

    // Tampilkan empty state jika tidak ada card yang terlihat
    const grid = document.getElementById('ordersGrid');
    const visibleCards = [...document.querySelectorAll('.order-card')].filter(c => c.style.display !== 'none');
    const existingEmpty = grid.querySelector('.empty-state-dynamic');
    if (existingEmpty) existingEmpty.remove();
    if (visibleCards.length === 0) {
      const emptyLabels = {
        pending:  { icon: '⏳', text: 'Tidak ada order pending' },
        diproses: { icon: '🔄', text: 'Tidak ada order sedang diproses' },
        selesai:  { icon: '✅', text: 'Belum ada order yang selesai' },
      };
      const lbl = emptyLabels[status] || { icon: '📭', text: 'Tidak ada order' };
      const div = document.createElement('div');
      div.className = 'empty-state empty-state-dynamic';
      div.innerHTML = `<div class="icon">${lbl.icon}</div><p style="font-size:14px;font-weight:700;color:var(--text-main)">${lbl.text}</p>`;
      grid.appendChild(div);
    }
  }
  // Default tampilkan pending
  filterOrders('pending', document.querySelector('.tab-btn'));

  /* ── MODAL ── */
  function openModal(id) {
    const d = window._orderData[id];
    if (!d) return;

    // Header
    document.getElementById('mResi').textContent     = d.resi;
    document.getElementById('mResiCode').textContent = d.resi;
    document.getElementById('mDate').textContent     = d.date;
    document.getElementById('mService').textContent  = d.serviceType;
    document.getElementById('mDistance').textContent = d.distance;

    // Customer
    document.getElementById('mCustAv').textContent   = d.custName.charAt(0).toUpperCase();
    document.getElementById('mCustName').textContent = d.custName;
    document.getElementById('mCustPhone').textContent = '📞 ' + d.custPhone;

    // Info
    document.getElementById('mPrice').textContent  = d.price;
    document.getElementById('mMethod').textContent = d.method;
    document.getElementById('mPickup').textContent = d.pickup;
    document.getElementById('mDest').textContent   = d.destination;

    // Item/penerima (kirim barang)
    if (d.itemName || d.receiverName) {
      document.getElementById('mItemWrap').style.display = 'block';
      document.getElementById('mItemName').textContent     = d.itemName || '-';
      document.getElementById('mReceiverName').textContent = d.receiverName || '-';
    } else {
      document.getElementById('mItemWrap').style.display = 'none';
    }

    // Catatan
    if (d.notes) {
      document.getElementById('mNotesWrap').style.display = 'block';
      document.getElementById('mNotes').textContent = d.notes;
    } else {
      document.getElementById('mNotesWrap').style.display = 'none';
    }

    // ── Bukti Pembayaran ──
    const proofBadge   = document.getElementById('mProofStatusBadge');
    const proofTime    = document.getElementById('mProofUploadTime');
    const proofContent = document.getElementById('mProofContent');

    proofContent.innerHTML = '';
    proofTime.style.display = 'none';

    if (d.proofStatus === 'lunas') {
      proofBadge.innerHTML = '<span class="proof-status-badge psb-lunas">✅ Pembayaran Terverifikasi</span>';
    } else if (d.proofStatus === 'menunggu_verifikasi') {
      proofBadge.innerHTML = '<span class="proof-status-badge psb-menunggu">🔍 Menunggu Verifikasi Admin</span>';
    } else if (d.proofStatus === 'ditolak') {
      proofBadge.innerHTML = '<span class="proof-status-badge psb-ditolak">❌ Bukti Ditolak</span>';
    } else {
      proofBadge.innerHTML = '<span class="proof-status-badge psb-tidak">— Belum Ada Bukti</span>';
    }

    if (d.proofUploadedAt) {
      document.getElementById('mProofUploadTimeText').textContent = 'Diupload: ' + d.proofUploadedAt;
      proofTime.style.display = 'block';
    }

    if (d.proofUrl) {
      if (['jpg','jpeg','png'].includes(d.proofExt)) {
        proofContent.innerHTML = `
          <div class="proof-img-wrap" onclick="openLightbox('${d.proofUrl}')">
            <img src="${d.proofUrl}" alt="Bukti Pembayaran">
          </div>
          <div style="font-size:11px;color:#64748B;text-align:center;">🔍 Klik gambar untuk perbesar</div>`;
      } else {
        proofContent.innerHTML = `
          <div class="proof-pdf-wrap">
            <span style="font-size:24px">📄</span>
            <div>
              <div style="font-size:13px;font-weight:700">Bukti Pembayaran (PDF)</div>
              <a href="${d.proofUrl}" target="_blank" style="font-size:12px;color:#1D4ED8;font-weight:600;text-decoration:none;">Buka File ↗</a>
            </div>
          </div>`;
      }
    } else {
      proofContent.innerHTML = `
        <div class="proof-empty">
          <div style="font-size:28px;margin-bottom:6px">🧾</div>
          <p style="font-size:12.5px;color:#94A3B8;font-weight:600">Belum ada bukti pembayaran.</p>
        </div>`;
    }

    // ── Footer Buttons ──
    const footer = document.getElementById('mFooter');
    let btns = '<button class="modal-btn-close" onclick="closeModal()">Tutup</button>';

    if (d.status === 'pending') {
      btns += `
        <form method="POST" action="${d.rejectUrl}" style="flex:1;min-width:100px;">
          <input type="hidden" name="_token" value="{{ csrf_token() }}">
          <button type="submit" class="modal-btn-reject" style="width:100%"
            onclick="return confirm('Yakin tolak order ini?')">❌ Tolak</button>
        </form>
        <form method="POST" action="${d.acceptUrl}" style="flex:2;min-width:140px;">
          <input type="hidden" name="_token" value="{{ csrf_token() }}">
          <button type="submit" class="modal-btn-accept" style="width:100%">✅ Terima Order</button>
        </form>`;
    } else if (d.status === 'diproses') {
      if (['Transfer','Ewallet','Qris'].includes(d.method) && !d.paymentConfirmed) {
        btns += `
          <form method="POST" action="${d.bayarUrl}" style="flex:1;min-width:120px;">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <button type="submit" class="modal-btn-accept" style="width:100%;background:linear-gradient(135deg,#F59E0B,#D97706)">
              💳 Konfirmasi Bayar
            </button>
          </form>`;
      }
      btns += `
        <form method="POST" action="${d.completeUrl}" style="flex:2;min-width:140px;">
          <input type="hidden" name="_token" value="{{ csrf_token() }}">
          <button type="submit" class="modal-btn-complete" style="width:100%"
            onclick="return confirm('Tandai order ini sebagai selesai?')">🏁 Selesaikan Order</button>
        </form>`;
    }
    // Untuk status selesai: hanya tombol Tutup (sudah ada di btns default)

    footer.innerHTML = btns;

    document.getElementById('orderModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('orderModal').classList.remove('open');
    document.body.style.overflow = '';
  }

  function handleOverlay(e) {
    if (e.target === document.getElementById('orderModal')) closeModal();
  }

  /* ── Lightbox ── */
  function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxOverlay').classList.add('active');
  }
  function closeLightbox() {
    document.getElementById('lightboxOverlay').classList.remove('active');
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeLightbox(); closeModal(); }
  });
</script>
@endsection
@endsection