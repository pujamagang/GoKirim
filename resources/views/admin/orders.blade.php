@extends('layouts.admin')

@section('page_title', 'Manajemen Order')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
    --shadow-md:  0 4px 20px rgba(22,163,74,0.11);
    --shadow-lg:  0 8px 32px rgba(22,163,74,0.14);
    --radius:     16px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  .orders-wrap {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--text-main);
  }

  /* ── PAGE HEADER ── */
  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
  }
  .page-header-left h1 {
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    color: var(--text-main);
  }
  .page-header-left p {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 3px;
  }

  /* ── STAT CARDS ── */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 24px;
  }
  @media(max-width:768px){ .stats-grid{ grid-template-columns: 1fr; } }

  .stat-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 22px 20px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: transform .2s, box-shadow .2s;
  }
  .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
  .stat-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    border-radius: var(--radius) var(--radius) 0 0;
  }
  .stat-card::before {
    content: '';
    position: absolute;
    bottom: -30px; right: -30px;
    width: 100px; height: 100px;
    border-radius: 50%;
    opacity: .05;
  }
  .sc-green::after  { background: linear-gradient(90deg,#22C55E,#4ADE80); }
  .sc-green::before { background: #22C55E; }
  .sc-teal::after   { background: linear-gradient(90deg,#14B8A6,#2DD4BF); }
  .sc-teal::before  { background: #14B8A6; }
  .sc-amber::after  { background: linear-gradient(90deg,#F59E0B,#FBBF24); }
  .sc-amber::before { background: #F59E0B; }

  .stat-icon {
    width: 42px; height: 42px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 19px;
    margin-bottom: 14px;
  }
  .sc-green .stat-icon { background: #DCFCE7; }
  .sc-teal  .stat-icon { background: #CCFBF1; }
  .sc-amber .stat-icon { background: #FFFBEB; }

  .stat-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-muted);
    margin-bottom: 5px;
  }
  .stat-value {
    font-size: 34px;
    font-weight: 800;
    line-height: 1;
    color: var(--text-main);
    margin-bottom: 8px;
  }
  .stat-sub { font-size: 12px; color: var(--text-muted); }
  .stat-sub .up   { color: var(--green-600); font-weight: 700; }
  .stat-sub .down { color: #EF4444; font-weight: 700; }

  /* ── TOOLBAR ── */
  .toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    flex-wrap: wrap;
  }
  .search-box {
    flex: 1;
    min-width: 220px;
    position: relative;
  }
  .search-box input {
    width: 100%;
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 10px 16px 10px 40px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px;
    color: var(--text-main);
    outline: none;
    box-shadow: var(--shadow-sm);
    transition: border-color .2s, box-shadow .2s;
  }
  .search-box input::placeholder { color: #A3B9AC; }
  .search-box input:focus {
    border-color: var(--green-500);
    box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
  }
  .search-icon {
    position: absolute;
    left: 13px; top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    pointer-events: none;
  }
  .filter-select {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 10px 14px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-main);
    outline: none;
    cursor: pointer;
    box-shadow: var(--shadow-sm);
    transition: border-color .2s;
  }
  .filter-select:focus { border-color: var(--green-500); }

  /* ── TABLE CARD ── */
  .table-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }
  .table-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 22px;
    border-bottom: 1.5px solid var(--border);
  }
  .table-title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-main);
    display: flex; align-items: center; gap: 8px;
  }
  .table-count-pill {
    font-size: 11px;
    font-weight: 700;
    background: var(--green-100);
    color: var(--green-700);
    padding: 3px 10px;
    border-radius: 100px;
  }

  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }

  thead tr th {
    padding: 11px 16px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--text-muted);
    text-align: left;
    background: var(--bg-base);
    border-bottom: 1.5px solid var(--border);
    white-space: nowrap;
  }

  tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
  }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: #F5FDF8; }
  tbody tr td {
    padding: 13px 16px;
    font-size: 13.5px;
    color: var(--text-main);
    vertical-align: middle;
  }

  /* ── TD STYLES ── */
  .td-customer { display: flex; align-items: center; gap: 10px; }
  .cust-avatar {
    width: 34px; height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--green-500), var(--green-800));
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #fff; flex-shrink: 0;
  }
  .cust-name { font-weight: 600; font-size: 13.5px; }

  .service-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 11px;
    border-radius: 100px;
    background: #F0FDF4;
    color: var(--green-700);
    border: 1px solid var(--green-100);
  }

  .td-dest  { font-size: 13px; color: var(--text-muted); }
  .td-price { font-weight: 700; color: var(--green-700); }

  .status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 100px;
    font-size: 11.5px;
    font-weight: 700;
  }
  .s-pending  { background: #FFFBEB; color: #D97706; }
  .s-diproses { background: #ECFDF5; color: #059669; }
  .s-selesai  { background: #F0FDF4; color: var(--green-700); border: 1px solid var(--green-100); }
  .s-default  { background: #F3F4F6; color: #6B7280; }

  .action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px; height: 30px;
    border-radius: 8px;
    font-size: 14px;
    text-decoration: none;
    transition: background .15s;
    cursor: pointer;
    border: none;
    background: transparent;
  }
  .action-btn:hover { background: var(--green-100); }
  .action-btn.danger:hover { background: #FEE2E2; }

  /* ── EMPTY STATE ── */
  .empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-muted);
  }
  .empty-state .empty-icon { font-size: 48px; margin-bottom: 14px; }
  .empty-state p { font-size: 14px; }

  /* ── PAGINATION ── */
  .pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 22px;
    border-top: 1.5px solid var(--border);
    font-size: 12.5px;
    color: var(--text-muted);
    flex-wrap: wrap;
    gap: 10px;
  }

  /* ── SUCCESS ALERT ── */
  .alert-success {
    background: #ECFDF5;
    border: 1.5px solid var(--green-100);
    color: var(--green-700);
    border-radius: 10px;
    padding: 12px 18px;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  /* ── ANIMATIONS ── */
  .fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.04s }
  .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s }

  /* ══════════════════════════════
     MODAL DETAIL ORDER
  ══════════════════════════════ */
  .modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(3px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }
  .modal-overlay.open {
    display: flex;
    animation: fadeOverlay .2s ease;
  }
  @keyframes fadeOverlay { from { opacity: 0; } to { opacity: 1; } }

  .modal-box {
    background: #fff;
    border-radius: 20px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.18);
    overflow: hidden;
    animation: slideUp .25s ease;
  }
  @keyframes slideUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .modal-header {
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .modal-header-title {
    font-size: 15px;
    font-weight: 800;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .modal-close {
    width: 32px; height: 32px;
    border-radius: 8px;
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
    font-size: 17px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background .15s;
    line-height: 1;
  }
  .modal-close:hover { background: rgba(255,255,255,0.35); }

  .modal-body { padding: 22px 24px; }

  .modal-customer {
    display: flex;
    align-items: center;
    gap: 14px;
    background: var(--bg-base);
    border: 1.5px solid var(--border);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 20px;
  }
  .modal-avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--green-500), var(--green-800));
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; font-weight: 800; color: #fff; flex-shrink: 0;
  }
  .modal-cust-name  { font-size: 14.5px; font-weight: 700; color: var(--text-main); }
  .modal-cust-label { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

  .modal-rows { display: flex; flex-direction: column; gap: 0; }
  .modal-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 11px 0;
    border-bottom: 1px solid var(--border);
  }
  .modal-row:last-child { border-bottom: none; }
  .modal-row-label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    white-space: nowrap;
  }
  .modal-row-value {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-main);
    text-align: right;
  }
  .modal-price { color: var(--green-700); font-weight: 800; }

  .modal-footer {
    padding: 14px 24px;
    border-top: 1.5px solid var(--border);
    display: flex;
    justify-content: flex-end;
  }
  .btn-close-modal {
    background: var(--bg-base);
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 9px 22px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-main);
    cursor: pointer;
    transition: background .15s;
  }
  .btn-close-modal:hover { background: var(--green-100); }
</style>


<div class="orders-wrap">

  @if(session('success'))
  <div class="alert-success">✅ {{ session('success') }}</div>
  @endif

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="page-header-left">
      <h1>📦 Manajemen Order</h1>
      <p>Kelola semua order pengiriman GoKirim</p>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">📦</div>
      <div class="stat-label">Total Order</div>
      <div class="stat-value">{{ $orders->count() }}</div>
      <div class="stat-sub"><span class="up">↑ 12%</span> vs minggu lalu</div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Order Selesai</div>
      <div class="stat-value">{{ $orders->where('status','selesai')->count() }}</div>
      <div class="stat-sub">
        <span class="up">
          {{ $orders->count() > 0
            ? round($orders->where('status','selesai')->count() / $orders->count() * 100)
            : 0 }}%
        </span> tingkat selesai
      </div>
    </div>
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">⏳</div>
      <div class="stat-label">Diproses</div>
      <div class="stat-value">{{ $orders->where('status','diproses')->count() }}</div>
      <div class="stat-sub">{{ $orders->where('status','pending')->count() }} pending menunggu</div>
    </div>
  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari customer atau tujuan..." />
    </div>
    <select class="filter-select" id="statusFilter">
      <option value="">Semua Status</option>
      <option value="pending">⏳ Pending</option>
      <option value="diproses">🔄 Diproses</option>
      <option value="selesai">✅ Selesai</option>
    </select>
  </div>

  <!-- TABLE -->
  <div class="table-card">
    <div class="table-card-header">
      <div class="table-title">
        🧾 Daftar Order
        <span class="table-count-pill" id="rowCount">{{ $orders->count() }} order</span>
      </div>
    </div>

    <div class="table-wrap">
      <table id="ordersTable">
        <thead>
          <tr>
            <th>Customer</th>
            <th>Layanan</th>
            <th>Tujuan</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $order)
          <tr class="order-row"
              data-status="{{ strtolower($order->status) }}"
              data-search="{{ strtolower(($order->user->name ?? '') . ' ' . $order->destination) }}">

            <td>
              <div class="td-customer">
                <div class="cust-avatar">{{ strtoupper(substr($order->user->name ?? 'C', 0, 1)) }}</div>
                <div class="cust-name">{{ $order->user->name ?? '-' }}</div>
              </div>
            </td>

            <td><span class="service-badge">{{ $order->service_type }}</span></td>
            <td><span class="td-dest">{{ $order->destination }}</span></td>
            <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>

            <td>
              @php $st = strtolower($order->status); @endphp
              @if($st === 'pending')
                <span class="status-badge s-pending">⏳ Pending</span>
              @elseif($st === 'diproses')
                <span class="status-badge s-diproses">🔄 Diproses</span>
              @elseif($st === 'selesai')
                <span class="status-badge s-selesai">✅ Selesai</span>
              @else
                <span class="status-badge s-default">{{ $order->status }}</span>
              @endif
            </td>

            <td>
              <div style="display:flex;gap:4px;align-items:center">

                {{-- DETAIL → buka modal (tanpa pindah halaman) --}}
                <button type="button" class="action-btn" title="Detail"
                  onclick="openModal({
                    id:          '{{ $order->id }}',
                    customer:    '{{ addslashes($order->user->name ?? '-') }}',
                    initial:     '{{ strtoupper(substr($order->user->name ?? 'C', 0, 1)) }}',
                    service:     '{{ addslashes($order->service_type) }}',
                    destination: '{{ addslashes($order->destination) }}',
                    price:       'Rp {{ number_format($order->price) }}',
                    status:      '{{ $order->status }}',
                    created:     '{{ $order->created_at->format('d M Y, H:i') }}'
                  })">👁️</button>

              </div>
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Belum ada order yang tersedia.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $orders->count() }}</b> dari {{ $orders->count() }} order</span>
    </div>
  </div>

</div><!-- /orders-wrap -->


<!-- ══════════════════════════
     MODAL DETAIL ORDER
══════════════════════════ -->
<div class="modal-overlay" id="detailModal">
  <div class="modal-box">

    <div class="modal-header">
      <div class="modal-header-title">📦 Detail Order</div>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>

    <div class="modal-body">

      <div class="modal-customer">
        <div class="modal-avatar" id="m-initial">-</div>
        <div>
          <div class="modal-cust-name"  id="m-customer">-</div>
          <div class="modal-cust-label">Customer</div>
        </div>
      </div>

      <div class="modal-rows">
        <div class="modal-row">
          <span class="modal-row-label">ID Order</span>
          <span class="modal-row-value" id="m-id">-</span>
        </div>
        <div class="modal-row">
          <span class="modal-row-label">Layanan</span>
          <span class="modal-row-value" id="m-service">-</span>
        </div>
        <div class="modal-row">
          <span class="modal-row-label">Tujuan</span>
          <span class="modal-row-value" id="m-destination">-</span>
        </div>
        <div class="modal-row">
          <span class="modal-row-label">Harga</span>
          <span class="modal-row-value modal-price" id="m-price">-</span>
        </div>
        <div class="modal-row">
          <span class="modal-row-label">Status</span>
          <span class="modal-row-value" id="m-status">-</span>
        </div>
        <div class="modal-row">
          <span class="modal-row-label">Tanggal</span>
          <span class="modal-row-value" id="m-created">-</span>
        </div>
      </div>

    </div>

    <div class="modal-footer">
      <button class="btn-close-modal" onclick="closeModal()">Tutup</button>
    </div>

  </div>
</div>


<script>
  /* ── Filter ── */
  const searchInput  = document.getElementById('searchInput');
  const statusFilter = document.getElementById('statusFilter');
  const rows         = document.querySelectorAll('.order-row');
  const visibleCount = document.getElementById('visibleCount');
  const rowCount     = document.getElementById('rowCount');

  function filterTable() {
    const q      = searchInput.value.toLowerCase();
    const status = statusFilter.value.toLowerCase();
    let count    = 0;
    rows.forEach(row => {
      const show = row.dataset.search.includes(q) &&
                   (!status || row.dataset.status === status);
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    visibleCount.textContent = count;
    rowCount.textContent = count + ' order';
  }
  searchInput.addEventListener('input',   filterTable);
  statusFilter.addEventListener('change', filterTable);

  /* ── Modal ── */
  const statusHtml = {
    pending:  '<span style="background:#FFFBEB;color:#D97706;padding:3px 12px;border-radius:100px;font-size:12px;font-weight:700;">⏳ Pending</span>',
    diproses: '<span style="background:#ECFDF5;color:#059669;padding:3px 12px;border-radius:100px;font-size:12px;font-weight:700;">🔄 Diproses</span>',
    selesai:  '<span style="background:#F0FDF4;color:#15803D;padding:3px 12px;border-radius:100px;font-size:12px;font-weight:700;border:1px solid #DCFCE7;">✅ Selesai</span>',
  };

  function openModal(d) {
    document.getElementById('m-initial').textContent     = d.initial;
    document.getElementById('m-customer').textContent    = d.customer;
    document.getElementById('m-id').textContent          = '#' + d.id;
    document.getElementById('m-service').textContent     = d.service;
    document.getElementById('m-destination').textContent = d.destination;
    document.getElementById('m-price').textContent       = d.price;
    document.getElementById('m-created').textContent     = d.created;
    document.getElementById('m-status').innerHTML =
      statusHtml[d.status.toLowerCase()] ||
      `<span style="background:#F3F4F6;color:#6B7280;padding:3px 12px;border-radius:100px;font-size:12px;font-weight:700;">${d.status}</span>`;

    document.getElementById('detailModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('detailModal').classList.remove('open');
    document.body.style.overflow = '';
  }

  // Klik di luar modal box → tutup
  document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });

  // Tekan Escape → tutup
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
  });
</script>

@endsection