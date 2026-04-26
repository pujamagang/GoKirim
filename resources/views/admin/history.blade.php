@extends('layouts.admin')

@section('page_title', 'Histori Pemesanan')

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
  .history-wrap { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); }
  .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
  .page-header-left h1 { font-size: 24px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header-left p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }
  .btn-export { display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,var(--green-500),var(--green-700));color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;padding:10px 20px;border-radius:10px;border:none;cursor:pointer;box-shadow:0 4px 14px rgba(22,163,74,0.30);transition:transform .2s,box-shadow .2s; }
  .btn-export:hover { transform:translateY(-2px);box-shadow:0 6px 20px rgba(22,163,74,0.38); }
  .stats-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px; }
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  @media(max-width:500px){.stats-grid{grid-template-columns:1fr;}}
  .stat-card { background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:20px 18px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s; }
  .stat-card:hover { transform:translateY(-3px);box-shadow:var(--shadow-lg); }
  .stat-card::after { content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0; }
  .sc-green::after  { background:linear-gradient(90deg,#22C55E,#4ADE80); }
  .sc-teal::after   { background:linear-gradient(90deg,#14B8A6,#2DD4BF); }
  .sc-amber::after  { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
  .sc-red::after    { background:linear-gradient(90deg,#EF4444,#F87171); }
  .stat-icon { width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px; }
  .sc-green .stat-icon { background:#DCFCE7; }
  .sc-teal  .stat-icon { background:#CCFBF1; }
  .sc-amber .stat-icon { background:#FFFBEB; }
  .sc-red   .stat-icon { background:#FEF2F2; }
  .stat-label { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:5px; }
  .stat-value { font-size:28px;font-weight:800;line-height:1;color:var(--text-main);margin-bottom:6px; }
  .stat-sub   { font-size:12px;color:var(--text-muted); }
  .stat-sub .up   { color:var(--green-600);font-weight:700; }
  .stat-sub .down { color:#EF4444;font-weight:700; }
  .toolbar { display:flex;align-items:center;gap:12px;margin-bottom:18px;flex-wrap:wrap; }
  .search-box { flex:1;min-width:200px;position:relative; }
  .search-box input { width:100%;background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 16px 10px 40px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;box-shadow:var(--shadow-sm);transition:border-color .2s,box-shadow .2s; }
  .search-box input::placeholder { color:#A3B9AC; }
  .search-box input:focus { border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,0.12); }
  .search-icon { position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:15px;pointer-events:none; }
  .filter-select { background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;color:var(--text-main);outline:none;cursor:pointer;box-shadow:var(--shadow-sm); }
  .filter-select:focus { border-color:var(--green-500); }
  .date-range { display:flex;align-items:center;gap:8px;background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:8px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--text-muted);box-shadow:var(--shadow-sm); }
  .date-range input[type="date"] { border:none;outline:none;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--text-main);background:transparent;cursor:pointer; }
  .table-card { background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden; }
  .table-card-header { display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1.5px solid var(--border); }
  .table-title { font-size:14.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px; }
  .table-count-pill { font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px; }
  .table-wrap { overflow-x:auto; }
  table { width:100%;border-collapse:collapse; }
  thead tr th { padding:11px 16px;font-size:11px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);text-align:left;background:var(--bg-base);border-bottom:1.5px solid var(--border);white-space:nowrap; }
  tbody tr { border-bottom:1px solid var(--border);transition:background .15s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#F5FDF8; }
  tbody tr td { padding:13px 16px;font-size:13.5px;color:var(--text-main);vertical-align:middle; }
  .order-id { font-weight:700;color:var(--green-700);font-size:12.5px; }
  .td-customer { display:flex;align-items:center;gap:10px; }
  .cust-avatar { width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--green-500),var(--green-800));display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#fff;flex-shrink:0; }
  .cust-name  { font-weight:600;font-size:13.5px; }
  .cust-phone { font-size:11px;color:var(--text-muted); }
  .td-driver-chip { display:inline-flex;align-items:center;gap:6px;background:var(--bg-base);border:1px solid var(--border);border-radius:100px;padding:4px 10px;font-size:12px;font-weight:600;color:var(--text-main); }
  .td-dest  { font-size:13px;color:var(--text-muted);max-width:140px; }
  .td-price { font-weight:700;color:var(--green-700); }
  .td-date  { font-size:12.5px;color:var(--text-muted);white-space:nowrap; }
  .status-badge { display:inline-block;padding:4px 12px;border-radius:100px;font-size:11.5px;font-weight:700; }
  .s-selesai  { background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100); }
  .s-diproses { background:#ECFDF5;color:#059669; }
  .s-pending  { background:#FFFBEB;color:#D97706; }
  .s-batal    { background:#FEF2F2;color:#DC2626;border:1px solid #FECACA; }
  .proof-badge { display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:100px;font-size:11px;font-weight:700;white-space:nowrap; }
  .pb-ada      { background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE; }
  .pb-tidak    { background:#F3F4F6;color:#6B7280;border:1px solid #E5E7EB; }
  .pb-verified { background:#ECFDF5;color:var(--green-700);border:1px solid var(--green-100); }
  .pb-ditolak  { background:#FEF2F2;color:#DC2626;border:1px solid #FECACA; }
  .action-btn { display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;font-size:14px;cursor:pointer;border:none;background:transparent;transition:background .15s; }
  .action-btn:hover { background:var(--green-100); }

  /* DRAWER */
  .drawer-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,0.3);backdrop-filter:blur(3px);z-index:999; }
  .drawer-overlay.active { display:block; }
  .drawer { position:fixed;top:0;right:-520px;height:100%;width:480px;max-width:95vw;background:#fff;box-shadow:-8px 0 40px rgba(22,163,74,0.14);z-index:1000;padding:28px;transition:right .3s cubic-bezier(.4,0,.2,1);overflow-y:auto; }
  .drawer.open { right:0; }
  .drawer-header { display:flex;justify-content:space-between;align-items:center;margin-bottom:24px; }
  .drawer-title  { font-size:16px;font-weight:800; }
  .drawer-close  { width:30px;height:30px;border-radius:8px;border:none;background:var(--bg-base);font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text-muted);transition:background .15s; }
  .drawer-close:hover { background:var(--green-100); }
  .info-section { margin-bottom:22px; }
  .info-section-title { font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:10px; }
  .info-row { display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;gap:12px; }
  .info-key { font-size:13px;color:var(--text-muted); }
  .info-val { font-size:13px;font-weight:600;color:var(--text-main);text-align:right; }
  .divider { border:none;border-top:1.5px solid var(--border);margin:18px 0; }
  .timeline { position:relative;padding-left:24px; }
  .timeline::before { content:'';position:absolute;left:7px;top:6px;bottom:6px;width:2px;background:var(--border); }
  .tl-item { position:relative;margin-bottom:20px; }
  .tl-dot { position:absolute;left:-20px;top:3px;width:14px;height:14px;border-radius:50%;background:var(--green-500);border:3px solid #fff;box-shadow:0 0 0 2px var(--green-500); }
  .tl-dot.inactive { background:#E5E7EB;box-shadow:0 0 0 2px #F3F4F6; }
  .tl-time  { font-size:11px;color:var(--text-muted);margin-bottom:2px; }
  .tl-label { font-size:13px;font-weight:700;color:var(--text-main); }
  .tl-desc  { font-size:12px;color:var(--text-muted);margin-top:2px; }

  /* BUKTI — Drawer */
  .proof-drawer-section { margin-bottom:22px; }
  .proof-img-container { width:100%;border-radius:12px;overflow:hidden;border:2px solid var(--border);background:var(--bg-base);position:relative;margin-top:10px; }
  .proof-img-container img { width:100%;max-height:260px;object-fit:contain;display:block;background:#fff;cursor:zoom-in; }
  .proof-img-overlay { position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(0,0,0,0.55));padding:10px 12px;display:flex;justify-content:flex-end; }
  .proof-pdf-box { display:flex;align-items:center;gap:12px;background:var(--bg-base);border:1.5px solid var(--border);border-radius:12px;padding:14px 16px;margin-top:10px; }
  .no-proof-box { text-align:center;padding:24px 16px;background:#F9FAFB;border-radius:12px;border:1.5px dashed #E5E7EB;margin-top:10px; }

  /* Verifikasi buttons */
  .verif-actions { display:flex;gap:8px;margin-top:12px; }
  .btn-setujui { flex:1;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,var(--green-500),var(--green-700));color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 3px 10px rgba(22,163,74,.25);transition:transform .2s,opacity .2s;display:flex;align-items:center;justify-content:center;gap:6px; }
  .btn-setujui:hover:not(:disabled) { transform:translateY(-1px); }
  .btn-setujui:disabled { opacity:.45;cursor:not-allowed;transform:none; }
  .btn-tolak { flex:1;padding:10px;border-radius:10px;border:1.5px solid #FECACA;background:#FEF2F2;color:#DC2626;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:6px; }
  .btn-tolak:hover { background:#FEE2E2; }

  /* Harus lihat bukti dulu hint */
  .proof-view-hint { font-size:11px;color:#D97706;margin-top:6px;text-align:center;padding:6px 10px;background:#FFFBEB;border-radius:8px;border:1px solid #FDE68A; }

  /* Lightbox */
  .lightbox-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:99999;align-items:center;justify-content:center;backdrop-filter:blur(4px); }
  .lightbox-overlay.active { display:flex; }
  .lightbox-inner { position:relative;max-width:90vw;max-height:90vh; }
  .lightbox-inner img { max-width:90vw;max-height:85vh;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,.6);display:block; }
  .lightbox-close { position:absolute;top:-14px;right:-14px;width:32px;height:32px;border-radius:50%;background:#fff;border:none;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.25); }

  /* Pagination */
  .pagination-wrap { display:flex;align-items:center;justify-content:space-between;padding:14px 22px;border-top:1.5px solid var(--border);font-size:12.5px;color:var(--text-muted);flex-wrap:wrap;gap:10px; }
  .page-btns { display:flex;gap:6px; }
  .page-btn { width:30px;height:30px;border-radius:8px;border:1.5px solid var(--border);background:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;color:var(--text-muted);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .15s; }
  .page-btn:hover,.page-btn.active { background:var(--green-500);color:#fff;border-color:var(--green-500); }

  .fade-in { opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to{opacity:1;transform:translateY(0);} }
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}.fade-in:nth-child(4){animation-delay:.16s}
</style>


<div class="history-wrap">

  <div class="page-header">
    <div class="page-header-left">
      <h1>📋 Histori Pemesanan</h1>
      <p>Riwayat lengkap semua transaksi pengiriman GoKirim</p>
    </div>
    <button class="btn-export" onclick="exportCSV()">⬇️ Export CSV</button>
  </div>

  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">📋</div>
      <div class="stat-label">Total Transaksi</div>
      <div class="stat-value">{{ $orders->count() }}</div>
      <div class="stat-sub"><span class="up">↑ 12%</span> vs bulan lalu</div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Selesai</div>
      <div class="stat-value">{{ $orders->where('status','selesai')->count() }}</div>
      <div class="stat-sub"><span class="up">{{ $orders->count() > 0 ? round($orders->where('status','selesai')->count()/$orders->count()*100) : 0 }}%</span> tingkat sukses</div>
    </div>
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">⏳</div>
      <div class="stat-label">Diproses</div>
      <div class="stat-value">{{ $orders->where('status','diproses')->count() }}</div>
      <div class="stat-sub">{{ $orders->where('status','pending')->count() }} pending</div>
    </div>
    <div class="stat-card sc-red fade-in">
      <div class="stat-icon">❌</div>
      <div class="stat-label">Dibatalkan</div>
      <div class="stat-value">{{ $orders->where('status','batal')->count() }}</div>
      <div class="stat-sub"><span class="down">{{ $orders->count() > 0 ? round($orders->where('status','batal')->count()/$orders->count()*100) : 0 }}%</span> dari total</div>
    </div>
  </div>

  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari ID order, customer, driver..."/>
    </div>
    <select class="filter-select" id="statusFilter">
      <option value="">Semua Status</option>
      <option value="selesai">✅ Selesai</option>
      <option value="diproses">🔄 Diproses</option>
      <option value="pending">⏳ Pending</option>
      <option value="batal">❌ Batal</option>
    </select>
    <select class="filter-select" id="proofFilter">
      <option value="">Semua Bukti</option>
      <option value="ada">📎 Ada Bukti</option>
      <option value="tidak">🚫 Belum Upload</option>
      <option value="menunggu_verifikasi">🔍 Perlu Verifikasi</option>
    </select>
    <div class="date-range">
      📅 <input type="date" id="dateFrom"> — <input type="date" id="dateTo">
    </div>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <div class="table-title">
        🧾 Riwayat Transaksi
        <span class="table-count-pill" id="rowCount">{{ $orders->count() }} transaksi</span>
      </div>
    </div>

    <div class="table-wrap">
      <table id="historyTable">
        <thead>
          <tr>
            <th>ID Order</th>
            <th>Customer</th>
            <th>Driver</th>
            <th>Tujuan</th>
            <th>Harga</th>
            <th>Bukti Bayar</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $order)
          @php
            $proofPath   = $order->payment?->bukti_pembayaran ?? null;
            $proofStatus = $order->payment?->status ?? null;
          @endphp
          <tr class="order-row"
              data-status="{{ strtolower($order->status) }}"
              data-date="{{ $order->created_at->format('Y-m-d') }}"
              data-proof="{{ $proofStatus ?? 'tidak' }}"
              data-search="{{ strtolower('#'.$order->id.' '.($order->user->name ?? '').' '.($order->driver->name ?? '').' '.$order->destination) }}">

            <td><span class="order-id">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span></td>

            <td>
              <div class="td-customer">
                <div class="cust-avatar">{{ strtoupper(substr($order->user->name ?? 'C', 0, 1)) }}</div>
                <div>
                  <div class="cust-name">{{ $order->user->name ?? '-' }}</div>
                  <div class="cust-phone">{{ $order->user->phone ?? '' }}</div>
                </div>
              </div>
            </td>

            <td>
              <span class="td-driver-chip">🚚 {{ $order->driver->name ?? 'Belum ditugaskan' }}</span>
            </td>

            <td><span class="td-dest">{{ $order->destination }}</span></td>

            <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>

            <td>
              @if($proofPath && $proofStatus === 'lunas')
                <span class="proof-badge pb-verified">✅ Terverifikasi</span>
              @elseif($proofPath && $proofStatus === 'menunggu_verifikasi')
                <span class="proof-badge pb-ada">🔍 Perlu Verif</span>
              @elseif($proofPath && $proofStatus === 'ditolak')
                <span class="proof-badge pb-ditolak">❌ Ditolak</span>
              @elseif($proofPath)
                <span class="proof-badge pb-ada">📎 Ada</span>
              @else
                <span class="proof-badge pb-tidak">— Belum</span>
              @endif
            </td>

            <td>
              <div class="td-date">{{ $order->created_at->format('d M Y') }}</div>
              <div style="font-size:11px;color:var(--text-muted)">{{ $order->created_at->format('H:i') }}</div>
            </td>

            <td>
              @php $st = strtolower($order->status); @endphp
              @if($st === 'selesai')      <span class="status-badge s-selesai">✅ Selesai</span>
              @elseif($st === 'diproses') <span class="status-badge s-diproses">🔄 Diproses</span>
              @elseif($st === 'pending')  <span class="status-badge s-pending">⏳ Pending</span>
              @elseif($st === 'batal')    <span class="status-badge s-batal">❌ Batal</span>
              @else <span class="status-badge" style="background:#F3F4F6;color:#6B7280">{{ $order->status }}</span>
              @endif
            </td>

            <td>
              <button class="action-btn btn-detail" title="Lihat Detail"
                data-id="{{ $order->id }}"
                data-payment-id="{{ $order->payment?->id }}"
                data-ordernum="#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}"
                data-customer="{{ $order->user->name ?? '-' }}"
                data-phone="{{ $order->user->phone ?? '-' }}"
                data-driver="{{ $order->driver->name ?? 'Belum ditugaskan' }}"
                data-destination="{{ $order->destination }}"
                data-price="Rp {{ number_format($order->price) }}"
                data-service="{{ $order->service_type }}"
                data-status="{{ $order->status }}"
                data-date="{{ $order->created_at->format('d M Y, H:i') }}"
                data-proof-path="{{ $proofPath ? asset('storage/' . $proofPath) : '' }}"
                data-proof-ext="{{ $proofPath ? strtolower(pathinfo($proofPath, PATHINFO_EXTENSION)) : '' }}"
                data-proof-status="{{ $proofStatus ?? '' }}"
                data-proof-uploaded="{{ $order->payment?->payment_proof_uploaded_at?->format('d M Y, H:i') ?? '' }}"
                data-verif-url="{{ $order->payment ? route('admin.payments.verifikasi', $order->payment->id) : '' }}"
              >👁️</button>
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="9">
              <div style="text-align:center;padding:60px 20px;color:var(--text-muted)">
                <div style="font-size:48px;margin-bottom:14px">📭</div>
                <p style="font-size:14px">Belum ada histori transaksi.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $orders->count() }}</b> dari {{ $orders->count() }} transaksi</span>
      <div class="page-btns">
        <button class="page-btn">‹</button>
        <button class="page-btn active">1</button>
        <button class="page-btn">›</button>
      </div>
    </div>
  </div>

</div>


<!-- DRAWER DETAIL -->
<div class="drawer-overlay" id="drawerOverlay"></div>
<div class="drawer" id="drawer">
  <div class="drawer-header">
    <div class="drawer-title">📋 Detail Order <span id="d-ordernum" style="color:var(--green-600)"></span></div>
    <button class="drawer-close" id="drawerClose">✕</button>
  </div>

  <div class="info-section">
    <div class="info-section-title">Informasi Customer</div>
    <div class="info-row"><span class="info-key">Nama</span><span class="info-val" id="d-customer"></span></div>
    <div class="info-row"><span class="info-key">Telepon</span><span class="info-val" id="d-phone"></span></div>
  </div>

  <hr class="divider">

  <div class="info-section">
    <div class="info-section-title">Informasi Pengiriman</div>
    <div class="info-row"><span class="info-key">Driver</span><span class="info-val" id="d-driver"></span></div>
    <div class="info-row"><span class="info-key">Tujuan</span><span class="info-val" id="d-destination"></span></div>
    <div class="info-row"><span class="info-key">Layanan</span><span class="info-val" id="d-service"></span></div>
    <div class="info-row"><span class="info-key">Total Harga</span><span class="info-val" id="d-price" style="color:var(--green-700);font-size:15px;font-weight:800"></span></div>
    <div class="info-row"><span class="info-key">Tanggal</span><span class="info-val" id="d-date"></span></div>
    <div class="info-row"><span class="info-key">Status</span><span class="info-val" id="d-status"></span></div>
  </div>

  <hr class="divider">

  <!-- BUKTI PEMBAYARAN -->
  <div class="proof-drawer-section" id="proofSection">
    <div class="info-section-title">💳 Bukti Pembayaran</div>
    <div id="d-proof-status-wrap" style="margin-bottom:10px;"></div>
    <div id="d-proof-content"></div>

    <!-- Verifikasi actions (muncul jika ada bukti & menunggu_verifikasi) -->
    <div id="d-verif-actions" style="display:none;">
      <div id="proof-view-hint" class="proof-view-hint" style="display:none;">
        👆 Klik gambar bukti terlebih dahulu untuk mengaktifkan tombol verifikasi
      </div>
      <div class="verif-actions" style="margin-top:10px;">
        <button type="button" class="btn-setujui" id="btnSetujui"
                onclick="submitVerif(event,'setujui')" disabled>
          ✅ Setujui & Lunas
        </button>
        <button type="button" class="btn-tolak" onclick="submitVerif(event,'tolak')">
          ❌ Tolak Bukti
        </button>
      </div>
    </div>
  </div>

  <hr class="divider">

  <div class="info-section">
    <div class="info-section-title">Timeline Pengiriman</div>
    <div class="timeline">
      <div class="tl-item">
        <div class="tl-dot"></div>
        <div class="tl-time" id="tl-time-1">—</div>
        <div class="tl-label">Order Dibuat</div>
        <div class="tl-desc">Customer membuat pesanan</div>
      </div>
      <div class="tl-item">
        <div class="tl-dot" id="tl-dot-2"></div>
        <div class="tl-time">—</div>
        <div class="tl-label">Driver Ditugaskan</div>
        <div class="tl-desc" id="tl-desc-2">Menunggu penugasan driver</div>
      </div>
      <div class="tl-item">
        <div class="tl-dot inactive" id="tl-dot-3"></div>
        <div class="tl-time">—</div>
        <div class="tl-label">Dalam Perjalanan</div>
        <div class="tl-desc">Paket sedang diantarkan</div>
      </div>
      <div class="tl-item">
        <div class="tl-dot inactive" id="tl-dot-4"></div>
        <div class="tl-time">—</div>
        <div class="tl-label">Terkirim</div>
        <div class="tl-desc">Paket telah sampai tujuan</div>
      </div>
    </div>
  </div>
</div>

<!-- LIGHTBOX -->
<div class="lightbox-overlay" id="lightboxOverlay" onclick="closeLightbox()">
  <div class="lightbox-inner" onclick="event.stopPropagation()">
    <button class="lightbox-close" onclick="closeLightbox()">✕</button>
    <img src="" id="lightboxImg" alt="Bukti Pembayaran">
  </div>
</div>


<script>
  // ── FILTER ──
  const searchInput  = document.getElementById('searchInput');
  const statusFilter = document.getElementById('statusFilter');
  const proofFilter  = document.getElementById('proofFilter');
  const dateFrom     = document.getElementById('dateFrom');
  const dateTo       = document.getElementById('dateTo');
  const rows         = document.querySelectorAll('.order-row');
  const visibleCount = document.getElementById('visibleCount');
  const rowCount     = document.getElementById('rowCount');

  function filterTable() {
    const q      = searchInput.value.toLowerCase();
    const status = statusFilter.value.toLowerCase();
    const proof  = proofFilter.value.toLowerCase();
    const from   = dateFrom.value;
    const to     = dateTo.value;
    let count = 0;

    rows.forEach(row => {
      const matchSearch = row.dataset.search.includes(q);
      const matchStatus = !status || row.dataset.status === status;
      const rowDate     = row.dataset.date;
      const matchDate   = (!from || rowDate >= from) && (!to || rowDate <= to);

      let matchProof = true;
      if (proof === 'ada')                      matchProof = row.dataset.proof !== 'tidak' && row.dataset.proof !== '';
      else if (proof === 'tidak')               matchProof = !row.dataset.proof || row.dataset.proof === 'tidak' || row.dataset.proof === '';
      else if (proof === 'menunggu_verifikasi') matchProof = row.dataset.proof === 'menunggu_verifikasi';

      const show = matchSearch && matchStatus && matchDate && matchProof;
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });

    visibleCount.textContent = count;
    rowCount.textContent     = count + ' transaksi';
  }

  searchInput.addEventListener('input', filterTable);
  statusFilter.addEventListener('change', filterTable);
  proofFilter.addEventListener('change', filterTable);
  dateFrom.addEventListener('change', filterTable);
  dateTo.addEventListener('change', filterTable);

  // ── DRAWER ──
  const drawer        = document.getElementById('drawer');
  const drawerOverlay = document.getElementById('drawerOverlay');
  let currentVerifUrl = '';
  let proofViewed     = false;  // Track apakah admin sudah lihat bukti

  function openDrawer(btn) {
    // Reset state
    proofViewed = false;

    // Basic info
    document.getElementById('d-ordernum').textContent    = btn.dataset.ordernum;
    document.getElementById('d-customer').textContent    = btn.dataset.customer;
    document.getElementById('d-phone').textContent       = btn.dataset.phone;
    document.getElementById('d-driver').textContent      = btn.dataset.driver;
    document.getElementById('d-destination').textContent = btn.dataset.destination;
    document.getElementById('d-service').textContent     = btn.dataset.service;
    document.getElementById('d-price').textContent       = btn.dataset.price;
    document.getElementById('d-date').textContent        = btn.dataset.date;
    document.getElementById('tl-time-1').textContent     = btn.dataset.date;

    // Status badge
    const st = btn.dataset.status.toLowerCase();
    const badges = {
      selesai:  '<span class="status-badge s-selesai">✅ Selesai</span>',
      diproses: '<span class="status-badge s-diproses">🔄 Diproses</span>',
      pending:  '<span class="status-badge s-pending">⏳ Pending</span>',
      batal:    '<span class="status-badge s-batal">❌ Batal</span>',
    };
    document.getElementById('d-status').innerHTML = badges[st] || st;

    // Timeline
    document.getElementById('tl-dot-2').className = 'tl-dot' + (['selesai','diproses'].includes(st) ? '' : ' inactive');
    document.getElementById('tl-dot-3').className = 'tl-dot' + (['selesai','diproses'].includes(st) ? '' : ' inactive');
    document.getElementById('tl-dot-4').className = 'tl-dot' + (st === 'selesai' ? '' : ' inactive');
    document.getElementById('tl-desc-2').textContent = btn.dataset.driver !== 'Belum ditugaskan'
      ? btn.dataset.driver + ' ditugaskan' : 'Menunggu penugasan driver';

    // ── BUKTI PEMBAYARAN ──
    const proofPath     = btn.dataset.proofPath;
    const proofExt      = btn.dataset.proofExt;
    const proofStatus   = btn.dataset.proofStatus;
    const proofUploaded = btn.dataset.proofUploaded;
    currentVerifUrl     = btn.dataset.verifUrl;

    const proofStatusWrap = document.getElementById('d-proof-status-wrap');
    const verifActions    = document.getElementById('d-verif-actions');
    const proofContent    = document.getElementById('d-proof-content');
    const btnSetujui      = document.getElementById('btnSetujui');
    const proofViewHint   = document.getElementById('proof-view-hint');

    // Reset
    verifActions.style.display = 'none';
    proofContent.innerHTML     = '';
    btnSetujui.disabled        = true;

    // Status badge
    if (proofStatus === 'lunas') {
      proofStatusWrap.innerHTML = '<span style="display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:100px;background:#ECFDF5;color:#15803D;border:1px solid #A7F3D0;font-size:12px;font-weight:700;">✅ Pembayaran Terverifikasi</span>';
    } else if (proofStatus === 'menunggu_verifikasi') {
      proofStatusWrap.innerHTML = '<span style="display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:100px;background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;font-size:12px;font-weight:700;">🔍 Menunggu Verifikasi Admin</span>'
        + (proofUploaded ? `<div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Diupload: ${proofUploaded}</div>` : '');
    } else if (proofStatus === 'ditolak') {
      proofStatusWrap.innerHTML = '<span style="display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:100px;background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;font-size:12px;font-weight:700;">❌ Ditolak — Menunggu Upload Ulang</span>';
    } else {
      proofStatusWrap.innerHTML = '<span style="display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:100px;background:#F3F4F6;color:#6B7280;border:1px solid #E5E7EB;font-size:12px;font-weight:700;">— Belum Ada Bukti</span>';
    }

    // Konten bukti
    if (proofPath) {
      if (['jpg','jpeg','png'].includes(proofExt)) {
        proofContent.innerHTML = `
          <div class="proof-img-container">
            <img src="${proofPath}" alt="Bukti Pembayaran" id="drawerProofImg" title="Klik untuk perbesar">
            <div class="proof-img-overlay">
              <a href="${proofPath}" target="_blank" style="font-size:11px;font-weight:700;color:#fff;background:rgba(0,0,0,.45);padding:4px 10px;border-radius:100px;text-decoration:none;">Buka ↗</a>
            </div>
          </div>
          <div style="font-size:11px;color:var(--text-muted);text-align:center;margin-top:5px;">🔍 Klik gambar untuk memperbesar</div>
        `;
        // Wajib klik gambar (lihat bukti) sebelum bisa setujui
        setTimeout(() => {
          const img = document.getElementById('drawerProofImg');
          if (img) {
            img.addEventListener('click', function() {
              openLightbox(proofPath);
              proofViewed = true;
              if (proofStatus === 'menunggu_verifikasi') {
                btnSetujui.disabled = false;
                proofViewHint.style.display = 'none';
              }
            });
          }
        }, 100);
      } else {
        // PDF — langsung aktifkan tombol karena tidak bisa di-preview
        proofContent.innerHTML = `
          <div class="proof-pdf-box">
            <span style="font-size:28px">📄</span>
            <div>
              <div style="font-size:13px;font-weight:700;color:var(--text-main);">Bukti Pembayaran (PDF)</div>
              <a href="${proofPath}" target="_blank" style="font-size:12px;color:#1D4ED8;font-weight:600;text-decoration:none;"
                 onclick="markProofViewed()">Buka & Unduh File ↗</a>
            </div>
          </div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:5px;">📎 Klik "Buka & Unduh File" untuk memeriksa bukti, lalu gunakan tombol verifikasi di bawah.</div>
        `;
        // PDF: tombol aktif setelah klik link buka
        proofViewed = false;
      }

      // Tampilkan tombol verifikasi jika menunggu_verifikasi
      if (proofStatus === 'menunggu_verifikasi' && currentVerifUrl) {
        verifActions.style.display = 'block';
        // Tampilkan hint jika gambar (PDF langsung bisa lihat)
        if (['jpg','jpeg','png'].includes(proofExt)) {
          proofViewHint.style.display = 'block';
          btnSetujui.disabled = true;
        } else {
          proofViewHint.style.display = 'none';
          // PDF: aktifkan setelah buka link
          btnSetujui.disabled = false;
        }
      }
    } else {
      proofContent.innerHTML = `
        <div class="no-proof-box">
          <div style="font-size:32px;margin-bottom:8px;">🧾</div>
          <p style="font-size:13px;color:var(--text-muted);">Customer belum mengupload bukti pembayaran.</p>
        </div>
      `;
    }

    drawer.classList.add('open');
    drawerOverlay.classList.add('active');
  }

  // Dipanggil saat admin klik link PDF
  function markProofViewed() {
    proofViewed = true;
    document.getElementById('btnSetujui').disabled = false;
  }

  function closeDrawer() {
    drawer.classList.remove('open');
    drawerOverlay.classList.remove('active');
  }

  document.querySelectorAll('.btn-detail').forEach(btn => { btn.onclick = () => openDrawer(btn); });
  document.getElementById('drawerClose').onclick = closeDrawer;
  drawerOverlay.onclick = closeDrawer;

  // ── Verifikasi bukti ──
  function submitVerif(e, action) {
    e.preventDefault();
    if (!currentVerifUrl) return;

    // Cek bukti sudah dilihat sebelum setujui
    if (action === 'setujui' && !proofViewed) {
      alert('⚠️ Harap klik gambar bukti untuk memeriksa terlebih dahulu sebelum menyetujui pembayaran.');
      return;
    }

    const confirmMsg = action === 'setujui'
      ? 'Setujui bukti pembayaran ini dan tandai sebagai LUNAS?'
      : 'Tolak bukti pembayaran ini? Customer perlu upload ulang.';

    if (!confirm(confirmMsg)) return;

    const form        = document.createElement('form');
    form.method       = 'POST';
    form.action       = currentVerifUrl;

    const csrfInput   = document.createElement('input');
    csrfInput.type    = 'hidden';
    csrfInput.name    = '_token';
    csrfInput.value   = document.querySelector('meta[name="csrf-token"]')?.content || '';
    form.appendChild(csrfInput);

    const methodInput = document.createElement('input');
    methodInput.type  = 'hidden';
    methodInput.name  = '_method';
    methodInput.value = 'PATCH';
    form.appendChild(methodInput);

    const actionInput = document.createElement('input');
    actionInput.type  = 'hidden';
    actionInput.name  = 'action';
    actionInput.value = action;
    form.appendChild(actionInput);

    document.body.appendChild(form);
    form.submit();
  }

  // ── EXPORT CSV ──
  function exportCSV() {
    const visibleRows = [...rows].filter(r => r.style.display !== 'none');
    const headers = ['ID Order','Customer','Driver','Tujuan','Harga','Bukti Bayar','Tanggal','Status'];
    const lines   = [headers.join(',')];

    visibleRows.forEach(row => {
      const cells = row.querySelectorAll('td');
      lines.push([
        cells[0].innerText.trim(),
        cells[1].innerText.trim().replace(/\n/g,' '),
        cells[2].innerText.trim(),
        cells[3].innerText.trim(),
        cells[4].innerText.trim(),
        cells[5].innerText.trim(),
        cells[6].innerText.trim().replace(/\n/g,' '),
        cells[7].innerText.trim(),
      ].map(v => `"${v}"`).join(','));
    });

    const blob = new Blob([lines.join('\n')], { type: 'text/csv' });
    const a    = document.createElement('a');
    a.href     = URL.createObjectURL(blob);
    a.download = 'histori-pemesanan.csv';
    a.click();
  }

  // ── Lightbox ──
  function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeLightbox() {
    document.getElementById('lightboxOverlay').classList.remove('active');
    document.body.style.overflow = '';
  }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeLightbox(); } });
</script>

@endsection