@extends('layouts.admin')

@section('page_title', 'Manajemen Pembayaran')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<style>
  :root {
    --green-50:   #F0FDF4;
    --green-100:  #DCFCE7;
    --green-500:  #22C55E;
    --green-600:  #16A34A;
    --green-700:  #15803D;
    --green-800:  #166534;
    --border:     #D1F0E0;
    --bg-base:    #F2FBF6;
    --text-main:  #1A2E1E;
    --text-muted: #6B8F78;
    --shadow-sm:  0 1px 4px rgba(22,163,74,0.08);
    --shadow-lg:  0 8px 32px rgba(22,163,74,0.14);
    --radius:     16px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  .pay-wrap { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); }

  .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
  .page-header-left h1 { font-size: 24px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header-left p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

  /* ── REVENUE HERO ── */
  .revenue-hero {
    background: linear-gradient(135deg, var(--green-600), var(--green-800));
    border-radius: var(--radius); padding: 28px 30px; margin-bottom: 20px;
    color: #fff; position: relative; overflow: hidden;
    box-shadow: 0 8px 32px rgba(22,163,74,0.30);
  }
  .revenue-hero::before { content:'💰'; position:absolute; right:24px; top:50%; transform:translateY(-50%); font-size:80px; opacity:.15; }
  .revenue-label { font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; opacity:.75; margin-bottom:8px; }
  .revenue-value { font-size:42px; font-weight:800; letter-spacing:-1px; margin-bottom:8px; }
  .revenue-sub   { font-size:13px; opacity:.75; }
  .revenue-up    { background:rgba(255,255,255,.2); border-radius:100px; padding:2px 10px; font-weight:700; font-size:12px; }

  /* ── STAT CARDS ── */
  .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
  @media(max-width:900px){ .stats-grid{ grid-template-columns:repeat(2,1fr); } }
  @media(max-width:480px){ .stats-grid{ grid-template-columns:1fr; } }

  .stat-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); padding:20px 18px; position:relative; overflow:hidden; box-shadow:var(--shadow-sm); transition:transform .2s,box-shadow .2s; }
  .stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-lg); }
  .stat-card::after { content:''; position:absolute; top:0; left:0; right:0; height:4px; border-radius:var(--radius) var(--radius) 0 0; }
  .sc-green::after { background:linear-gradient(90deg,#22C55E,#4ADE80); }
  .sc-teal::after  { background:linear-gradient(90deg,#14B8A6,#2DD4BF); }
  .sc-amber::after { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
  .sc-red::after   { background:linear-gradient(90deg,#EF4444,#F87171); }

  .stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; margin-bottom:12px; }
  .sc-green .stat-icon { background:#DCFCE7; }
  .sc-teal  .stat-icon { background:#CCFBF1; }
  .sc-amber .stat-icon { background:#FFFBEB; }
  .sc-red   .stat-icon { background:#FEF2F2; }

  .stat-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:5px; }
  .stat-value { font-size:26px; font-weight:800; color:var(--text-main); margin-bottom:6px; }
  .stat-sub   { font-size:12px; color:var(--text-muted); }
  .stat-sub .up   { color:var(--green-600); font-weight:700; }
  .stat-sub .down { color:#EF4444; font-weight:700; }

  /* ── TOOLBAR ── */
  .toolbar { display:flex; align-items:center; gap:12px; margin-bottom:18px; flex-wrap:wrap; }
  .search-box { flex:1; min-width:200px; position:relative; }
  .search-box input { width:100%; background:#fff; border:1.5px solid var(--border); border-radius:10px; padding:10px 16px 10px 40px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; color:var(--text-main); outline:none; box-shadow:var(--shadow-sm); transition:border-color .2s,box-shadow .2s; }
  .search-box input::placeholder { color:#A3B9AC; }
  .search-box input:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,0.12); }
  .search-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); font-size:15px; pointer-events:none; }
  .filter-select { background:#fff; border:1.5px solid var(--border); border-radius:10px; padding:10px 14px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:600; color:var(--text-main); outline:none; cursor:pointer; box-shadow:var(--shadow-sm); }
  .filter-select:focus { border-color:var(--green-500); }

  /* ── TABLE ── */
  .table-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; }
  .table-card-header { display:flex; align-items:center; justify-content:space-between; padding:18px 22px; border-bottom:1.5px solid var(--border); }
  .table-title { font-size:14.5px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; }
  .table-count-pill { font-size:11px; font-weight:700; background:var(--green-100); color:var(--green-700); padding:3px 10px; border-radius:100px; }

  .table-wrap { overflow-x:auto; }
  table { width:100%; border-collapse:collapse; }
  thead tr th { padding:11px 16px; font-size:11px; font-weight:700; letter-spacing:0.8px; text-transform:uppercase; color:var(--text-muted); text-align:left; background:var(--bg-base); border-bottom:1.5px solid var(--border); white-space:nowrap; }
  tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#F5FDF8; }
  tbody tr.row-cancelled { opacity:.65; }
  tbody tr.row-cancelled:hover { background:#FEF2F2; }
  tbody tr td { padding:13px 16px; font-size:13.5px; color:var(--text-main); vertical-align:middle; }

  .order-id    { font-weight:700; color:var(--green-700); font-size:12.5px; }
  .td-customer { display:flex; align-items:center; gap:10px; }
  .cust-avatar { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,var(--green-500),var(--green-800)); display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:800; color:#fff; flex-shrink:0; }
  .cust-name   { font-weight:600; font-size:13.5px; }

  /* Resi badge */
  .resi-badge { display:inline-flex; align-items:center; gap:4px; font-size:10.5px; font-weight:700; padding:2px 8px; border-radius:6px; background:#F1F5F9; color:#475569; border:1px solid #E2E8F0; font-family:monospace; margin-top:3px; letter-spacing:0.3px; }
  .cancelled-tag { display:inline-flex; align-items:center; gap:3px; font-size:10px; font-weight:700; padding:2px 7px; border-radius:100px; background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; margin-top:3px; }

  .method-badge { display:inline-flex; align-items:center; gap:5px; font-size:11.5px; font-weight:700; padding:4px 11px; border-radius:100px; }
  .m-transfer { background:#EFF6FF; color:#2563EB; border:1px solid #DBEAFE; }
  .m-cash     { background:#F0FDF4; color:var(--green-700); border:1px solid var(--green-100); }
  .m-qris     { background:#FFF7ED; color:#C2410C; border:1px solid #FED7AA; }
  .m-wallet   { background:#FAF5FF; color:#7C3AED; border:1px solid #EDE9FE; }

  .td-amount          { font-weight:800; color:var(--green-700); font-size:14px; }
  .td-amount.refunded { color:#EF4444; text-decoration:line-through; font-size:13px; }

  .pay-status { display:inline-block; padding:4px 12px; border-radius:100px; font-size:11.5px; font-weight:700; }
  .ps-lunas   { background:#F0FDF4; color:var(--green-700); border:1px solid var(--green-100); }
  .ps-pending { background:#FFFBEB; color:#D97706; border:1px solid #FDE68A; }
  .ps-gagal   { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }
  .ps-refund  { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .action-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:8px; font-size:15px; cursor:pointer; border:1.5px solid var(--border); background:#fff; transition:all .15s; }
  .action-btn:hover { background:var(--green-100); border-color:var(--green-500); transform:scale(1.08); }
  .btn-verify { display:inline-flex; align-items:center; gap:5px; background:var(--green-500); color:#fff; border:none; border-radius:8px; padding:5px 12px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; transition:background .15s; }
  .btn-verify:hover { background:var(--green-600); }
  .btn-refund-tbl { display:inline-flex; align-items:center; gap:5px; background:#FEF2F2; color:#DC2626; border:1.5px solid #FECACA; border-radius:8px; padding:5px 11px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; transition:all .15s; }
  .btn-refund-tbl:hover { background:#FEE2E2; }

  .pagination-wrap { display:flex; align-items:center; justify-content:space-between; padding:14px 22px; border-top:1.5px solid var(--border); font-size:12.5px; color:var(--text-muted); flex-wrap:wrap; gap:10px; }

  /* ── MODAL ── */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center; backdrop-filter:blur(3px); }
  .modal-overlay.open { display:flex; }
  .modal-box { background:#fff; border-radius:20px; padding:0; max-width:500px; width:92%; max-height:90vh; overflow:hidden; box-shadow:0 24px 72px rgba(0,0,0,0.22); animation:popIn .25s cubic-bezier(.34,1.56,.64,1) forwards; display:flex; flex-direction:column; }
  @keyframes popIn { from{opacity:0;transform:scale(.92) translateY(16px);} to{opacity:1;transform:scale(1) translateY(0);} }

  .modal-header { display:flex; align-items:center; justify-content:space-between; padding:20px 24px 16px; border-bottom:1.5px solid var(--border); background:var(--bg-base); border-radius:20px 20px 0 0; }
  .modal-header-left { display:flex; align-items:center; gap:10px; }
  .modal-header-left h2 { font-size:16px; font-weight:800; color:var(--text-main); }
  .modal-header-left span { font-size:12px; color:var(--text-muted); background:var(--green-100); padding:2px 9px; border-radius:100px; font-weight:700; }
  .modal-close { width:32px; height:32px; border-radius:50%; border:none; background:transparent; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s; color:var(--text-muted); }
  .modal-close:hover { background:var(--green-100); color:var(--text-main); }

  .modal-body { padding:22px 24px; overflow-y:auto; flex:1; }

  /* Cancelled banner */
  .modal-cancelled-banner { display:flex; align-items:flex-start; gap:10px; background:#FEF2F2; border:1.5px solid #FECACA; border-radius:12px; padding:14px 16px; margin-bottom:14px; }
  .ban-icon  { font-size:20px; flex-shrink:0; }
  .ban-title { font-size:13px; font-weight:800; color:#DC2626; margin-bottom:3px; }
  .ban-sub   { font-size:12px; color:#991B1B; line-height:1.5; }

  .modal-refund-done { display:flex; align-items:center; gap:8px; background:#F0FDF4; border:1.5px solid var(--green-100); border-radius:10px; padding:10px 14px; margin-bottom:12px; font-size:12px; color:var(--green-700); font-weight:700; }

  .modal-customer { display:flex; align-items:center; gap:14px; padding-bottom:18px; margin-bottom:18px; border-bottom:1.5px solid var(--border); }
  .modal-avatar { width:52px; height:52px; border-radius:50%; background:linear-gradient(135deg,var(--green-500),var(--green-800)); display:flex; align-items:center; justify-content:center; font-size:18px; font-weight:800; color:#fff; flex-shrink:0; }
  .modal-cust-name  { font-size:16px; font-weight:700; color:var(--text-main); }
  .modal-cust-email { font-size:12px; color:var(--text-muted); margin-top:2px; }

  .detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px; }
  .detail-item { background:var(--bg-base); border:1.5px solid var(--border); border-radius:12px; padding:12px 14px; }
  .detail-item-label { font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.7px; color:var(--text-muted); margin-bottom:5px; }
  .detail-item-value { font-size:14px; font-weight:700; color:var(--text-main); }
  .detail-item-value.green { color:var(--green-700); font-size:18px; }
  .detail-item-value.red   { color:#DC2626; }

  .modal-note { background:#FFFBEB; border:1.5px solid #FDE68A; border-radius:10px; padding:10px 14px; font-size:12px; color:#92400E; margin-bottom:4px; display:none; }
  .modal-note.show { display:block; }

  .modal-footer { padding:14px 24px 20px; border-top:1.5px solid var(--border); display:flex; gap:10px; }
  .btn-close-modal { flex:1; padding:11px; background:var(--bg-base); color:var(--text-muted); border:1.5px solid var(--border); border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; font-weight:700; cursor:pointer; transition:all .15s; }
  .btn-close-modal:hover { background:var(--green-100); color:var(--green-700); border-color:var(--green-500); }
  .btn-verify-modal { flex:1; padding:11px; background:var(--green-500); color:#fff; border:none; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; font-weight:700; cursor:pointer; transition:background .15s; display:none; align-items:center; justify-content:center; gap:6px; }
  .btn-verify-modal:hover { background:var(--green-600); }
  .btn-verify-modal.show { display:flex; }
  .btn-refund-modal { flex:1; padding:11px; background:#FEF2F2; color:#DC2626; border:1.5px solid #FECACA; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; font-weight:700; cursor:pointer; transition:all .15s; display:none; align-items:center; justify-content:center; gap:6px; }
  .btn-refund-modal:hover { background:#FEE2E2; }
  .btn-refund-modal.show { display:flex; }

  /* ── DRIVER CARD ── */
  .driver-card { background:linear-gradient(135deg,#F0FDF4,#DCFCE7); border:1.5px solid var(--green-100); border-radius:12px; padding:14px 16px; margin-bottom:12px; display:flex; align-items:center; gap:14px; }
  .driver-avatar { width:44px; height:44px; border-radius:50%; flex-shrink:0; background:linear-gradient(135deg,#14B8A6,#0F6E56); display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:800; color:#fff; }
  .driver-info { flex:1; min-width:0; }
  .driver-name { font-size:14px; font-weight:700; color:var(--text-main); }
  .driver-meta { font-size:12px; color:var(--text-muted); margin-top:3px; display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
  .vehicle-badge { display:inline-flex; align-items:center; gap:4px; font-size:11px; font-weight:700; padding:2px 9px; border-radius:100px; background:#CCFBF1; color:#0F6E56; border:1px solid #99F6E4; }
  .no-driver { background:var(--bg-base); border:1.5px dashed var(--border); border-radius:12px; padding:13px 16px; margin-bottom:12px; text-align:center; font-size:12.5px; color:var(--text-muted); }
  .modal-section-label { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--text-muted); margin-bottom:8px; margin-top:4px; }

  /* ── ANIMATIONS ── */
  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to{opacity:1;transform:translateY(0);} }
  .fade-in:nth-child(1){ animation-delay:.04s }
  .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s }
  .fade-in:nth-child(4){ animation-delay:.16s }

  .empty-state { text-align:center; padding:60px 20px; color:var(--text-muted); }
  .empty-state .icon { font-size:48px; margin-bottom:14px; }
  .empty-state p { font-size:14px; }
</style>


<div class="pay-wrap">

  <div class="page-header">
    <div class="page-header-left">
      <h1>💰 Manajemen Pembayaran</h1>
      <p>Pantau dan verifikasi semua transaksi pembayaran GoKirim</p>
    </div>
  </div>

  <div class="revenue-hero fade-in">
    <div class="revenue-label">Total Pendapatan Bulan Ini</div>
    <div class="revenue-value">Rp {{ number_format($payments->where('status','lunas')->sum('amount')) }}</div>
    <div class="revenue-sub">
      <span class="revenue-up">↑ 18%</span> &nbsp;dibanding bulan lalu
    </div>
  </div>

  @php
    $cancelledPayments = $payments->filter(fn($p) => in_array(strtolower($p->order->status ?? ''), ['batal','cancelled','dibatalkan']));
    $refundCount       = $payments->where('status','refund')->count();
  @endphp

  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Pembayaran Lunas</div>
      <div class="stat-value">{{ $payments->where('status','lunas')->count() }}</div>
      <div class="stat-sub"><span class="up">Rp {{ number_format($payments->where('status','lunas')->sum('amount')) }}</span> total</div>
    </div>
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">⏳</div>
      <div class="stat-label">Menunggu Verifikasi</div>
      <div class="stat-value">{{ $payments->where('status','pending')->count() }}</div>
      <div class="stat-sub"><span class="down">Perlu tindakan</span></div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">📊</div>
      <div class="stat-label">Total Transaksi</div>
      <div class="stat-value">{{ $payments->count() }}</div>
      <div class="stat-sub"><span class="up">↑ 9%</span> vs bulan lalu</div>
    </div>
    <div class="stat-card sc-red fade-in">
      <div class="stat-icon">↩️</div>
      <div class="stat-label">Pengembalian Dana</div>
      <div class="stat-value">{{ $refundCount }}</div>
      <div class="stat-sub"><span class="down">{{ $cancelledPayments->count() }} order dibatalkan</span></div>
    </div>
  </div>

  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari ID, resi, customer, metode..."/>
    </div>
    <select class="filter-select" id="statusFilter">
      <option value="">Semua Status</option>
      <option value="lunas">✅ Lunas</option>
      <option value="pending">⏳ Pending</option>
      <option value="refund">↩️ Refund</option>
      <option value="gagal">❌ Gagal</option>
    </select>
    <select class="filter-select" id="methodFilter">
      <option value="">Semua Metode</option>
      <option value="transfer">💳 Transfer Bank</option>
      <option value="cash">💵 Cash</option>
      <option value="qris">📱 QRIS</option>
      <option value="wallet">👛 E-Wallet</option>
    </select>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <div class="table-title">
        🧾 Daftar Pembayaran
        <span class="table-count-pill" id="rowCount">{{ $payments->count() }} transaksi</span>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID Bayar</th>
            <th>Customer</th>
            <th>Order / Resi</th>
            <th>Metode</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($payments as $pay)
          @php
            $method      = strtolower($pay->method ?? 'transfer');
            $methodClass = ['transfer'=>'m-transfer','cash'=>'m-cash','qris'=>'m-qris','wallet'=>'m-wallet'][$method] ?? 'm-transfer';
            $methodIcon  = ['transfer'=>'💳','cash'=>'💵','qris'=>'📱','wallet'=>'👛'][$method] ?? '💳';
            $st          = strtolower($pay->status);
            $custName    = $pay->order->user->name ?? '-';
            $custEmail   = $pay->order->user->email ?? '-';
            $custInitial = strtoupper(substr($custName, 0, 1));

            $resi        = $pay->order->resi ?? null;
            $orderStatus = strtolower($pay->order->status ?? '');
            $isCancelled = in_array($orderStatus, ['batal', 'cancelled', 'dibatalkan']);
            $needsRefund = $isCancelled && $st === 'lunas';
            $isRefunded  = $st === 'refund';

            $driver       = $pay->order->driver ?? null;
            $driverName   = $driver->name ?? null;
            $driverPhone  = $driver->phone ?? '-';
            $vehicleType  = $driver->vehicle_type ?? '-';
            $vehiclePlate = $driver->vehicle_plate ?? '-';
            $vehicleIcon  = match(strtolower($vehicleType ?? '')) {
              'motor', 'motorcycle' => '🏍️',
              'mobil', 'car'        => '🚗',
              'pickup'              => '🛻',
              'truk', 'truck'       => '🚛',
              default               => '🚚',
            };
          @endphp
          <tr class="pay-row {{ $isCancelled ? 'row-cancelled' : '' }}"
              data-status="{{ $st }}"
              data-method="{{ $method }}"
              data-search="{{ strtolower('#'.$pay->id.' '.($resi ?? '').' '.$custName.' '.$method) }}"
              data-id="{{ $pay->id }}"
              data-order-id="{{ str_pad($pay->order_id, 5, '0', STR_PAD_LEFT) }}"
              data-resi="{{ $resi ?? '-' }}"
              data-name="{{ addslashes($custName) }}"
              data-email="{{ addslashes($custEmail) }}"
              data-method-label="{{ ucfirst($pay->method ?? 'Transfer') }}"
              data-method-icon="{{ $methodIcon }}"
              data-method-class="{{ $methodClass }}"
              data-amount="Rp {{ number_format($pay->amount) }}"
              data-date="{{ $pay->created_at->format('d M Y') }}"
              data-time="{{ $pay->created_at->format('H:i') }}"
              data-st="{{ $st }}"
              data-is-cancelled="{{ $isCancelled ? '1' : '0' }}"
              data-needs-refund="{{ $needsRefund ? '1' : '0' }}"
              data-is-refunded="{{ $isRefunded ? '1' : '0' }}"
              data-driver-name="{{ addslashes($driverName ?? '') }}"
              data-driver-phone="{{ $driverPhone }}"
              data-vehicle-type="{{ $vehicleType }}"
              data-vehicle-plate="{{ strtoupper($vehiclePlate) }}"
              data-vehicle-icon="{{ $vehicleIcon }}">

            <td><span class="order-id">#{{ str_pad($pay->id, 5, '0', STR_PAD_LEFT) }}</span></td>

            <td>
              <div class="td-customer">
                <div class="cust-avatar">{{ $custInitial }}</div>
                <div class="cust-name">{{ $custName }}</div>
              </div>
            </td>

            <td>
              <span class="order-id">#{{ str_pad($pay->order_id, 5, '0', STR_PAD_LEFT) }}</span>
              @if($resi)
                <br><span class="resi-badge">📋 {{ $resi }}</span>
              @endif
              @if($isCancelled)
                <br><span class="cancelled-tag">🚫 Dibatalkan</span>
              @endif
            </td>

            <td>
              <span class="method-badge {{ $methodClass }}">
                {{ $methodIcon }} {{ ucfirst($pay->method ?? 'Transfer') }}
              </span>
            </td>

            <td>
              @if($isRefunded)
                <span class="td-amount refunded">Rp {{ number_format($pay->amount) }}</span>
                <br><span style="font-size:11px;color:#DC2626;font-weight:700;">↩️ Dikembalikan</span>
              @else
                <span class="td-amount">Rp {{ number_format($pay->amount) }}</span>
              @endif
            </td>

            <td style="font-size:12.5px;color:var(--text-muted);white-space:nowrap">
              {{ $pay->created_at->format('d M Y') }}<br>
              <span style="font-size:11px">{{ $pay->created_at->format('H:i') }}</span>
            </td>

            <td>
              @if($st === 'lunas')
                <span class="pay-status ps-lunas">✅ Lunas</span>
              @elseif($st === 'pending')
                <span class="pay-status ps-pending">⏳ Pending</span>
              @elseif($st === 'refund')
                <span class="pay-status ps-refund">↩️ Refund</span>
              @else
                <span class="pay-status ps-gagal">❌ Gagal</span>
              @endif
            </td>

            <td>
              <div style="display:flex;gap:5px;align-items:center;flex-wrap:wrap">
                @if($st === 'pending' && !$isCancelled)
                  <button class="btn-verify" onclick="verifyPayment({{ $pay->id }}, this)">✅ Verifikasi</button>
                @endif
                @if($needsRefund)
                  <button class="btn-refund-tbl" onclick="openDetail(this.closest('tr'))">↩️ Refund</button>
                @endif
                <button class="action-btn" title="Lihat Detail" onclick="openDetail(this.closest('tr'))">👁️</button>
              </div>
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="8">
              <div class="empty-state">
                <div class="icon">💳</div>
                <p>Belum ada data pembayaran.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $payments->count() }}</b> dari {{ $payments->count() }} transaksi</span>
    </div>
  </div>

</div>


{{-- ═══════════════════════════ MODAL DETAIL ═══════════════════════════ --}}
<div class="modal-overlay" id="detailModal" onclick="handleOverlayClick(event)">
  <div class="modal-box">

    <div class="modal-header">
      <div class="modal-header-left">
        <h2>🧾 Detail Pembayaran</h2>
        <span id="modalPayId">#00001</span>
      </div>
      <button class="modal-close" onclick="closeModal()" title="Tutup">✕</button>
    </div>

    <div class="modal-body">

      {{-- Banner pesanan dibatalkan --}}
      <div id="modalCancelledBanner" style="display:none">
        <div class="modal-cancelled-banner">
          <div class="ban-icon">🚫</div>
          <div>
            <div class="ban-title">Pesanan Dibatalkan</div>
            <div class="ban-sub" id="modalCancelledSub"></div>
          </div>
        </div>
      </div>

      {{-- Banner refund sudah selesai --}}
      <div id="modalRefundDone" style="display:none">
        <div class="modal-refund-done">
          ✅ Dana sebesar <strong id="modalRefundAmt"></strong> telah dikembalikan ke customer.
        </div>
      </div>

      {{-- Customer --}}
      <div class="modal-customer">
        <div class="modal-avatar" id="modalAvatar">A</div>
        <div>
          <div class="modal-cust-name" id="modalCustName">-</div>
          <div class="modal-cust-email" id="modalCustEmail">-</div>
        </div>
      </div>

      {{-- Amount + Status --}}
      <div class="detail-grid">
        <div class="detail-item">
          <div class="detail-item-label">Jumlah</div>
          <div id="modalAmount" class="detail-item-value green">-</div>
        </div>
        <div class="detail-item">
          <div class="detail-item-label">Status Bayar</div>
          <div id="modalStatus">-</div>
        </div>
      </div>

      {{-- Order + Resi --}}
      <div class="detail-grid">
        <div class="detail-item">
          <div class="detail-item-label">No. Order</div>
          <div class="detail-item-value" id="modalOrderId">-</div>
        </div>
        <div class="detail-item">
          <div class="detail-item-label">No. Resi</div>
          <div class="detail-item-value" id="modalResi" style="font-family:monospace;font-size:13px;word-break:break-all">-</div>
        </div>
      </div>

      {{-- Method + Date --}}
      <div class="detail-grid">
        <div class="detail-item">
          <div class="detail-item-label">Metode</div>
          <div id="modalMethod">-</div>
        </div>
        <div class="detail-item">
          <div class="detail-item-label">Tanggal</div>
          <div class="detail-item-value" id="modalDate" style="font-size:12px;line-height:1.5">-</div>
        </div>
      </div>

      {{-- Driver & Kendaraan --}}
      <div class="modal-section-label">🚚 Info Driver & Kendaraan</div>
      <div id="modalDriverCard"></div>

      {{-- Note for pending --}}
      <div class="modal-note" id="modalNote">
        ⚠️ Pembayaran ini masih <strong>menunggu verifikasi</strong>. Klik tombol Verifikasi untuk mengesahkan sebagai lunas.
      </div>

    </div>

    <div class="modal-footer">
      <button class="btn-close-modal" onclick="closeModal()">Tutup</button>
      <button class="btn-verify-modal" id="btnVerifyModal" onclick="verifyFromModal()">✅ Verifikasi Pembayaran</button>
      <button class="btn-refund-modal" id="btnRefundModal" onclick="refundFromModal()">↩️ Proses Refund</button>
    </div>

  </div>
</div>
{{-- ════════════════════════════════════════════════════════════════════ --}}


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

  /* ── FILTER ── */
  const rows = document.querySelectorAll('.pay-row');
  function filterTable() {
    const q      = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const method = document.getElementById('methodFilter').value;
    let count = 0;
    rows.forEach(row => {
      const show = row.dataset.search.includes(q)
        && (!status || row.dataset.status === status)
        && (!method || row.dataset.method === method);
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    document.getElementById('visibleCount').textContent = count;
    document.getElementById('rowCount').textContent = count + ' transaksi';
  }
  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('statusFilter').addEventListener('change', filterTable);
  document.getElementById('methodFilter').addEventListener('change', filterTable);

  /* ── STATUS BADGE ── */
  function statusBadge(st) {
    if (st === 'lunas')   return '<span class="pay-status ps-lunas">✅ Lunas</span>';
    if (st === 'pending') return '<span class="pay-status ps-pending">⏳ Pending</span>';
    if (st === 'refund')  return '<span class="pay-status ps-refund">↩️ Refund</span>';
    return '<span class="pay-status ps-gagal">❌ Gagal</span>';
  }

  /* ── OPEN MODAL ── */
  let currentPayId = null;

  function openDetail(row) {
    const d = row.dataset;
    currentPayId = d.id;

    document.getElementById('modalPayId').textContent    = '#' + String(d.id).padStart(5, '0');
    document.getElementById('modalCustName').textContent  = d.name;
    document.getElementById('modalCustEmail').textContent = d.email;
    document.getElementById('modalAvatar').textContent    = d.name.charAt(0).toUpperCase();
    document.getElementById('modalStatus').innerHTML      = statusBadge(d.st);
    document.getElementById('modalOrderId').textContent   = '#' + d.orderId;
    document.getElementById('modalResi').textContent      = (d.resi && d.resi !== '-') ? d.resi : '—';
    document.getElementById('modalMethod').innerHTML      =
      '<span class="method-badge ' + d.methodClass + '">' + d.methodIcon + ' ' + d.methodLabel + '</span>';
    document.getElementById('modalDate').textContent      = d.date + '\n' + d.time + ' WIB';
    document.getElementById('modalRefundAmt').textContent = d.amount;

    /* Amount display */
    const amtEl = document.getElementById('modalAmount');
    if (d.isRefunded === '1') {
      amtEl.className = 'detail-item-value red';
      amtEl.innerHTML = '<span style="text-decoration:line-through;opacity:.6">' + d.amount + '</span><br><span style="font-size:11px">↩️ Dikembalikan</span>';
    } else {
      amtEl.className = 'detail-item-value green';
      amtEl.textContent = d.amount;
    }

    /* Cancelled / refund banners */
    const banner     = document.getElementById('modalCancelledBanner');
    const refundDone = document.getElementById('modalRefundDone');
    if (d.isCancelled === '1') {
      banner.style.display = 'block';
      document.getElementById('modalCancelledSub').textContent = d.isRefunded === '1'
        ? 'Pesanan ini telah dibatalkan dan dana sudah dikembalikan ke customer.'
        : 'Pesanan ini telah dibatalkan. Dana yang telah dibayar perlu dikembalikan ke customer.';
      refundDone.style.display = d.isRefunded === '1' ? 'block' : 'none';
    } else {
      banner.style.display     = 'none';
      refundDone.style.display = 'none';
    }

    /* Driver card */
    const driverCard = document.getElementById('modalDriverCard');
    if (d.driverName && d.driverName.trim() !== '') {
      driverCard.innerHTML = `
        <div class="driver-card">
          <div class="driver-avatar">${d.driverName.charAt(0).toUpperCase()}</div>
          <div class="driver-info">
            <div class="driver-name">${d.driverName}</div>
            <div class="driver-meta">
              📞 ${d.driverPhone}
              <span class="vehicle-badge">${d.vehicleIcon} ${d.vehicleType} &nbsp;·&nbsp; ${d.vehiclePlate}</span>
            </div>
          </div>
        </div>`;
    } else {
      driverCard.innerHTML = `<div class="no-driver">🚫 Belum ada driver yang ditugaskan</div>`;
    }

    /* Pending note + verify button */
    const note   = document.getElementById('modalNote');
    const btnVer = document.getElementById('btnVerifyModal');
    const showVerify = d.st === 'pending' && d.isCancelled === '0';
    note.classList.toggle('show', showVerify);
    btnVer.classList.toggle('show', showVerify);

    /* Refund button */
    document.getElementById('btnRefundModal').classList.toggle('show', d.needsRefund === '1');

    document.getElementById('detailModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  /* ── CLOSE MODAL ── */
  function closeModal() {
    document.getElementById('detailModal').classList.remove('open');
    document.body.style.overflow = '';
  }
  function handleOverlayClick(e) {
    if (e.target === document.getElementById('detailModal')) closeModal();
  }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  /* ── VERIFY (tabel) ── */
  function verifyPayment(id, btn) {
    if (!confirm('Verifikasi pembayaran ini sebagai LUNAS?')) return;
    btn.disabled = true; btn.textContent = '⏳ Memproses...';
    axios.patch(`/admin/payments/${id}/verify`)
      .then(() => { alert('Pembayaran berhasil diverifikasi!'); location.reload(); })
      .catch(() => { alert('Gagal memverifikasi.'); btn.disabled = false; btn.textContent = '✅ Verifikasi'; });
  }

  /* ── VERIFY (modal) ── */
  function verifyFromModal() {
    if (!currentPayId) return;
    if (!confirm('Verifikasi pembayaran ini sebagai LUNAS?')) return;
    const btn = document.getElementById('btnVerifyModal');
    btn.disabled = true; btn.textContent = '⏳ Memproses...';
    axios.patch(`/admin/payments/${currentPayId}/verify`)
      .then(() => { alert('Pembayaran berhasil diverifikasi!'); location.reload(); })
      .catch(() => { alert('Gagal memverifikasi.'); btn.disabled = false; btn.innerHTML = '✅ Verifikasi Pembayaran'; });
  }

  /* ── REFUND (modal) ── */
  function refundFromModal() {
    if (!currentPayId) return;
    if (!confirm('Proses pengembalian dana ke customer?\n\nStatus pembayaran akan berubah menjadi REFUND.')) return;
    const btn = document.getElementById('btnRefundModal');
    btn.disabled = true; btn.textContent = '⏳ Memproses...';
    axios.patch(`/admin/payments/${currentPayId}/refund`)
      .then(() => { alert('Pengembalian dana berhasil diproses!'); location.reload(); })
      .catch(() => { alert('Gagal memproses refund.'); btn.disabled = false; btn.innerHTML = '↩️ Proses Refund'; });
  }
</script>

@endsection