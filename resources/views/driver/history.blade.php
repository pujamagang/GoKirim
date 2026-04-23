@extends('layouts.driver')
@section('page_title', 'Riwayat Order')
@section('content')
<style>
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  /* STATS */
  .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
  @media(max-width:700px){.stats-grid{grid-template-columns:1fr;}}
  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:20px 18px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0;}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-teal::after{background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}
  .stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;}
  .sc-green .stat-icon{background:#DCFCE7;}.sc-teal .stat-icon{background:#CCFBF1;}.sc-amber .stat-icon{background:#FFFBEB;}
  .stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:5px;}
  .stat-value{font-size:26px;font-weight:800;color:var(--text-main);}

  /* TOOLBAR */
  .toolbar{display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap;}
  .search-box{flex:1;min-width:200px;position:relative;}
  .search-box input{width:100%;background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 16px 10px 40px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;box-shadow:var(--shadow-sm);transition:border-color .2s;}
  .search-box input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);}
  .search-box input::placeholder{color:#A3B9AC;}
  .search-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:14px;pointer-events:none;}
  .filter-select{background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;color:var(--text-main);outline:none;cursor:pointer;box-shadow:var(--shadow-sm);}

  /* TABLE */
  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1.5px solid var(--border);}
  .table-title{font-size:14px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .table-count-pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}
  .table-wrap{overflow-x:auto;}
  table{width:100%;border-collapse:collapse;}
  thead tr th{padding:10px 16px;font-size:10.5px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--text-muted);text-align:left;background:var(--bg-base);border-bottom:1.5px solid var(--border);white-space:nowrap;}
  tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  tbody tr:last-child{border-bottom:none;}
  tbody tr:hover{background:#F5FDF8;}
  tbody tr td{padding:13px 16px;font-size:13px;color:var(--text-main);vertical-align:middle;}
  .resi-code{font-weight:700;font-size:12px;color:var(--green-700);font-family:monospace;}
  .td-customer{display:flex;align-items:center;gap:8px;}
  .cust-avatar{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--green-500),var(--green-700));display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#fff;flex-shrink:0;}
  .td-dest{font-size:12.5px;color:var(--text-muted);}
  .td-price{font-weight:700;color:var(--green-700);}
  .status-badge{display:inline-block;padding:4px 11px;border-radius:100px;font-size:11px;font-weight:700;}
  .s-completed{background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}
  .s-rejected{background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;}
  .pagination-wrap{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1.5px solid var(--border);font-size:12.5px;color:var(--text-muted);flex-wrap:wrap;gap:8px;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}.fade-in:nth-child(3){animation-delay:.12s}
</style>

<div class="page-header fade-in">
  <div><h1>📋 Riwayat Order</h1><p>Semua order yang pernah Anda tangani</p></div>
</div>

@php
  $completed = $orders->where('status','selesai');
  $rejected  = $orders->where('status','batal');
  $totalEarnings = $completed->sum('price');
@endphp

<div class="stats-grid">
  <div class="stat-card sc-green fade-in">
    <div class="stat-icon">✅</div>
    <div class="stat-label">Order Selesai</div>
    <div class="stat-value">{{ $completed->count() }}</div>
  </div>
  <div class="stat-card sc-teal fade-in">
    <div class="stat-icon">💰</div>
    <div class="stat-label">Total Pendapatan</div>
    <div class="stat-value" style="font-size:18px">Rp {{ number_format($totalEarnings) }}</div>
  </div>
  <div class="stat-card sc-amber fade-in">
    <div class="stat-icon">❌</div>
    <div class="stat-label">Ditolak</div>
    <div class="stat-value">{{ $rejected->count() }}</div>
  </div>
</div>

<div class="toolbar fade-in">
  <div class="search-box">
    <span class="search-icon">🔎</span>
    <input type="text" id="searchInput" placeholder="Cari resi atau customer...">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">Semua Status</option>
    <option value="selesai">✅ Selesai</option>
    <option value="batal">❌ Ditolak</option>
  </select>
</div>

<div class="table-card fade-in">
  <div class="table-card-header">
    <div class="table-title">
      🧾 Riwayat Transaksi
      <span class="table-count-pill" id="rowCount">{{ $orders->whereIn('status',['selesai','batal'])->count() }} order</span>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Resi</th><th>Customer</th><th>Tujuan</th><th>Harga</th><th>Tanggal</th><th>Status</th></tr>
      </thead>
      <tbody>
        @forelse($orders->whereIn('status',['selesai','batal']) as $order)
        @php $st = strtolower($order->status); @endphp
        <tr class="order-row"
            data-status="{{ $st }}"
            data-search="{{ strtolower(($order->resi??'').' '.($order->user->name??'').' '.$order->destination) }}">
          <td><span class="resi-code">{{ $order->resi ?? '#'.str_pad($order->id,5,'0',STR_PAD_LEFT) }}</span></td>
          <td>
            <div class="td-customer">
              <div class="cust-avatar">{{ strtoupper(substr($order->user->name??'C',0,1)) }}</div>
              <span>{{ $order->user->name ?? '-' }}</span>
            </div>
          </td>
          <td><span class="td-dest">{{ $order->destination }}</span></td>
          <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>
          <td style="font-size:12px;color:var(--text-muted);white-space:nowrap">
            {{ $order->created_at->format('d M Y') }}<br>
            <span style="font-size:11px">{{ $order->created_at->format('H:i') }}</span>
          </td>
          <td>
            @if($st==='selesai') <span class="status-badge s-completed">✅ Selesai</span>
            @else <span class="status-badge s-rejected">❌ Ditolak</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:50px 20px;color:var(--text-muted)">
          <div style="font-size:40px;margin-bottom:12px">📭</div>
          <p>Belum ada riwayat order.</p>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="pagination-wrap">
    <span>Menampilkan <b id="visibleCount">{{ $orders->whereIn('status',['selesai','batal'])->count() }}</b> order</span>
  </div>
</div>

@section('scripts')
<script>
  const rows = document.querySelectorAll('.order-row');
  function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const s = document.getElementById('statusFilter').value;
    let c = 0;
    rows.forEach(r => {
      const show = r.dataset.search.includes(q) && (!s || r.dataset.status === s);
      r.style.display = show ? '' : 'none';
      if(show) c++;
    });
    document.getElementById('visibleCount').textContent = c;
    document.getElementById('rowCount').textContent = c + ' order';
  }
  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('statusFilter').addEventListener('change', filterTable);
</script>
@endsection
@endsection