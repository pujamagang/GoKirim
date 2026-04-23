@extends('layouts.customer')

@section('page_title', 'Pesanan Saya')

@section('content')

<style>
  .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
  .page-header h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

  /* STATS */
  .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 24px; }
  @media(max-width:800px){ .stats-grid{ grid-template-columns: repeat(2,1fr); } }
  .stat-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); padding: 18px 16px; position: relative; overflow: hidden; box-shadow: var(--shadow-sm); transition: transform .2s, box-shadow .2s; }
  .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
  .stat-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; border-radius: var(--radius) var(--radius) 0 0; }
  .sc-green::after { background: linear-gradient(90deg,#22C55E,#4ADE80); }
  .sc-amber::after { background: linear-gradient(90deg,#F59E0B,#FBBF24); }
  .sc-teal::after  { background: linear-gradient(90deg,#14B8A6,#2DD4BF); }
  .sc-red::after   { background: linear-gradient(90deg,#EF4444,#F87171); }
  .stat-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; margin-bottom: 10px; }
  .sc-green .stat-icon { background: #DCFCE7; } .sc-amber .stat-icon { background: #FFFBEB; }
  .sc-teal  .stat-icon { background: #CCFBF1; } .sc-red   .stat-icon { background: #FEF2F2; }
  .stat-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: var(--text-muted); margin-bottom: 4px; }
  .stat-value { font-size: 26px; font-weight: 800; color: var(--text-main); }

  /* TOOLBAR */
  .toolbar { display: flex; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
  .search-box { flex: 1; min-width: 200px; position: relative; }
  .search-box input { width: 100%; background: #fff; border: 1.5px solid var(--border); border-radius: 10px; padding: 10px 16px 10px 40px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; color: var(--text-main); outline: none; box-shadow: var(--shadow-sm); transition: border-color .2s; }
  .search-box input:focus { border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,0.12); }
  .search-box input::placeholder { color: #A3B9AC; }
  .search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 14px; pointer-events: none; }
  .filter-select { background: #fff; border: 1.5px solid var(--border); border-radius: 10px; padding: 10px 14px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 600; color: var(--text-main); outline: none; cursor: pointer; box-shadow: var(--shadow-sm); }
  .filter-select:focus { border-color: var(--green-500); }

  /* TABLE */
  .table-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; }
  .table-card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1.5px solid var(--border); }
  .table-title { font-size: 14px; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 8px; }
  .table-count-pill { font-size: 11px; font-weight: 700; background: var(--green-100); color: var(--green-700); padding: 3px 10px; border-radius: 100px; }
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  thead tr th { padding: 10px 16px; font-size: 10.5px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; color: var(--text-muted); text-align: left; background: var(--bg-base); border-bottom: 1.5px solid var(--border); white-space: nowrap; }
  tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: #F5FDF8; }
  tbody tr td { padding: 13px 16px; font-size: 13px; color: var(--text-main); vertical-align: middle; }

  .resi-code { font-weight: 700; font-size: 12px; color: var(--green-700); font-family: monospace; }
  .service-chip { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 100px; background: #F0FDF4; color: var(--green-700); border: 1px solid var(--green-100); }
  .td-dest  { font-size: 12.5px; color: var(--text-muted); }
  .td-price { font-weight: 700; color: var(--green-700); }
  .td-date  { font-size: 12px; color: var(--text-muted); white-space: nowrap; }

  .status-badge { display: inline-block; padding: 4px 11px; border-radius: 100px; font-size: 11px; font-weight: 700; }
  .s-selesai  { background: #F0FDF4; color: var(--green-700); border: 1px solid var(--green-100); }
  .s-diproses { background: #ECFDF5; color: #059669; }
  .s-pending  { background: #FFFBEB; color: #D97706; }
  .s-batal    { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }

  .action-btn { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; padding: 5px 11px; border-radius: 8px; text-decoration: none; transition: background .15s; border: none; cursor: pointer; }
  .btn-detail { background: var(--green-100); color: var(--green-700); }
  .btn-detail:hover { background: #BBF7D0; }
  .btn-track  { background: #EFF6FF; color: #2563EB; }
  .btn-track:hover  { background: #DBEAFE; }

  .pagination-wrap { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1.5px solid var(--border); font-size: 12.5px; color: var(--text-muted); flex-wrap: wrap; gap: 8px; }

  .btn-new { display: inline-flex; align-items: center; gap: 7px; background: linear-gradient(135deg, var(--green-500), var(--green-700)); color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; padding: 9px 18px; border-radius: 10px; text-decoration: none; box-shadow: 0 4px 12px rgba(22,163,74,0.28); transition: transform .2s; }
  .btn-new:hover { transform: translateY(-1px); }

  .alert-success { background: #F0FDF4; border: 1.5px solid var(--green-100); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px; font-weight: 600; color: var(--green-700); display: flex; align-items: center; gap: 8px; }

  .fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.04s } .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s }
</style>


@if(session('success'))
<div class="alert-success">✅ {{ session('success') }}</div>
@endif

<div class="page-header fade-in">
  <div>
    <h1>📜 Pesanan Saya</h1>
    <p>Kelola semua pesanan pengiriman Anda</p>
  </div>
  <a href="{{ route('kirim-barang') }}" class="btn-new">+ Buat Pesanan</a>
</div>


{{-- STATS --}}
@php
  $total    = $orders->count();
  $pending  = $orders->where('status','pending')->count();
  $diproses = $orders->where('status','diproses')->count();
  $selesai  = $orders->where('status','selesai')->count();
@endphp

<div class="stats-grid">
  <div class="stat-card sc-green fade-in">
    <div class="stat-icon">📦</div>
    <div class="stat-label">Total Pesanan</div>
    <div class="stat-value">{{ $total }}</div>
  </div>
  <div class="stat-card sc-amber fade-in">
    <div class="stat-icon">⏳</div>
    <div class="stat-label">Pending</div>
    <div class="stat-value">{{ $pending }}</div>
  </div>
  <div class="stat-card sc-teal fade-in">
    <div class="stat-icon">🔄</div>
    <div class="stat-label">Diproses</div>
    <div class="stat-value">{{ $diproses }}</div>
  </div>
  <div class="stat-card sc-red fade-in">
    <div class="stat-icon">✅</div>
    <div class="stat-label">Selesai</div>
    <div class="stat-value">{{ $selesai }}</div>
  </div>
</div>


{{-- TOOLBAR --}}
<div class="toolbar">
  <div class="search-box">
    <span class="search-icon">🔎</span>
    <input type="text" id="searchInput" placeholder="Cari resi atau tujuan...">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">Semua Status</option>
    <option value="pending">⏳ Pending</option>
    <option value="diproses">🔄 Diproses</option>
    <option value="selesai">✅ Selesai</option>
    <option value="batal">❌ Batal</option>
  </select>
  <select class="filter-select" id="serviceFilter">
    <option value="">Semua Layanan</option>
    <option value="kirim_barang">📦 Kirim Barang</option>
    <option value="antar_orang">👥 Antar Orang</option>
  </select>
</div>


{{-- TABLE --}}
<div class="table-card">
  <div class="table-card-header">
    <div class="table-title">
      🧾 Daftar Pesanan
      <span class="table-count-pill" id="rowCount">{{ $orders->count() }} pesanan</span>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Resi</th>
          <th>Layanan</th>
          <th>Tujuan</th>
          <th>Harga</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
        @php $st = strtolower($order->status); @endphp
        <tr class="order-row"
            data-status="{{ $st }}"
            data-service="{{ $order->service_type }}"
            data-search="{{ strtolower(($order->resi ?? '').' '.$order->destination) }}">

          <td><span class="resi-code">{{ $order->resi ?? '#'.str_pad($order->id,5,'0',STR_PAD_LEFT) }}</span></td>

          <td>
            <span class="service-chip">
              {{ $order->service_type === 'kirim_barang' ? '📦 Kirim Barang' : '👥 Antar Orang' }}
            </span>
          </td>

          <td><span class="td-dest">{{ $order->destination }}</span></td>

          <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>

          <td>
            <div class="td-date">{{ $order->created_at->format('d M Y') }}</div>
            <div style="font-size:11px;color:var(--text-muted)">{{ $order->created_at->format('H:i') }}</div>
          </td>

          <td>
            @if($st === 'selesai')
              <span class="status-badge s-selesai">✅ Selesai</span>
            @elseif($st === 'diproses')
              <span class="status-badge s-diproses">🔄 Diproses</span>
            @elseif($st === 'pending')
              <span class="status-badge s-pending">⏳ Pending</span>
            @else
              <span class="status-badge s-batal">❌ Batal</span>
            @endif
          </td>

          <td>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
              <a href="{{ route('pesanan.detail', $order->id) }}" class="action-btn btn-detail">👁️ Detail</a>
              @if(in_array($st, ['pending','diproses']))
                <a href="{{ route('tracking', ['resi' => $order->resi ?? $order->id]) }}"
                   class="action-btn btn-track">🗺️ Lacak</a>
              @endif
            </div>
          </td>

        </tr>
        @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:50px 20px;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <p style="font-size:13px;margin-bottom:12px">Belum ada pesanan.</p>
            <a href="{{ route('kirim-barang') }}"
               style="display:inline-block;background:var(--green-500);color:#fff;padding:8px 20px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none">
              + Buat Pesanan
            </a>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination-wrap">
    <span>Menampilkan <b id="visibleCount">{{ $orders->count() }}</b> pesanan</span>
  </div>
</div>


@section('scripts')
<script>
  const rows    = document.querySelectorAll('.order-row');
  const rowCount = document.getElementById('rowCount');
  const visCount = document.getElementById('visibleCount');

  function filterTable() {
    const q       = document.getElementById('searchInput').value.toLowerCase();
    const status  = document.getElementById('statusFilter').value;
    const service = document.getElementById('serviceFilter').value;
    let count = 0;
    rows.forEach(row => {
      const show = row.dataset.search.includes(q)
        && (!status  || row.dataset.status  === status)
        && (!service || row.dataset.service === service);
      row.style.display = show ? '' : 'none';
      if(show) count++;
    });
    visCount.textContent = count;
    rowCount.textContent = count + ' pesanan';
  }

  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('statusFilter').addEventListener('change', filterTable);
  document.getElementById('serviceFilter').addEventListener('change', filterTable);
</script>
@endsection

@endsection