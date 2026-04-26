{{-- ============================================================ --}}
{{-- FILE: resources/views/customer/riwayat.blade.php            --}}
{{-- ============================================================ --}}
@extends('layouts.customer')
@section('page_title', 'Riwayat Pesanan')
@section('content')
<style>
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}
  .toolbar{display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap;}
  .search-box{flex:1;min-width:200px;position:relative;}
  .search-box input{width:100%;background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 16px 10px 40px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;box-shadow:var(--shadow-sm);transition:border-color .2s;}
  .search-box input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);}
  .search-box input::placeholder{color:#A3B9AC;}
  .search-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:14px;pointer-events:none;}
  .filter-select{background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;color:var(--text-main);outline:none;cursor:pointer;box-shadow:var(--shadow-sm);}
  .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
  @media(max-width:600px){.stats-grid{grid-template-columns:repeat(1,1fr);}}
  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:18px 16px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;}
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0;}
  .sc-blue::after{background:linear-gradient(90deg,#3B82F6,#60A5FA);}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-red::after{background:linear-gradient(90deg,#EF4444,#F87171);}
  .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:10px;}
  .sc-blue .stat-icon{background:#EFF6FF;}
  .sc-green .stat-icon{background:#DCFCE7;}
  .sc-red .stat-icon{background:#FEF2F2;}
  .stat-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--text-muted);margin-bottom:4px;}
  .stat-value{font-size:26px;font-weight:800;color:var(--text-main);}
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
  .td-dest{font-size:12.5px;color:var(--text-muted);}
  .td-price{font-weight:700;color:var(--green-700);}
  .status-badge{display:inline-block;padding:4px 11px;border-radius:100px;font-size:11px;font-weight:700;}
  .s-selesai{background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}
  .s-batal{background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;}
  .action-btn{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:700;padding:5px 11px;border-radius:8px;text-decoration:none;background:var(--green-100);color:var(--green-700);transition:background .15s;}
  .action-btn:hover{background:#BBF7D0;}
  .pagination-wrap{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1.5px solid var(--border);font-size:12.5px;color:var(--text-muted);flex-wrap:wrap;gap:8px;}
  .btn-back{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:var(--text-muted);text-decoration:none;padding:7px 14px;border:1.5px solid var(--border);border-radius:10px;background:#fff;transition:all .2s;}
  .btn-back:hover{border-color:var(--green-500);color:var(--green-700);}
  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-header fade-in">
  <div>
    <h1>📋 Riwayat Pesanan</h1>
    <p>Pesanan yang telah selesai atau dibatalkan</p>
  </div>
  <a href="{{ route('pesanan') }}" class="btn-back">🚚 Pesanan Aktif</a>
</div>

{{-- STATS --}}
@php
  $total   = $orders->count();
  $selesai = $orders->where('status', 'selesai')->count();
  $batal   = $orders->where('status', 'batal')->count();
@endphp

<div class="stats-grid fade-in">
  <div class="stat-card sc-blue">
    <div class="stat-icon">📋</div>
    <div class="stat-label">Total Riwayat</div>
    <div class="stat-value">{{ $total }}</div>
  </div>
  <div class="stat-card sc-green">
    <div class="stat-icon">✅</div>
    <div class="stat-label">Selesai</div>
    <div class="stat-value">{{ $selesai }}</div>
  </div>
  <div class="stat-card sc-red">
    <div class="stat-icon">❌</div>
    <div class="stat-label">Dibatalkan</div>
    <div class="stat-value">{{ $batal }}</div>
  </div>
</div>

<div class="toolbar fade-in">
  <div class="search-box">
    <span class="search-icon">🔎</span>
    <input type="text" id="searchInput" placeholder="Cari resi atau tujuan...">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">Semua Status</option>
    <option value="selesai">✅ Selesai</option>
    <option value="batal">❌ Batal</option>
  </select>
  <select class="filter-select" id="serviceFilter">
    <option value="">Semua Layanan</option>
    <option value="kirim_barang">📦 Kirim Barang</option>
    <option value="antar_orang">👥 Antar Orang</option>
  </select>
</div>

<div class="table-card fade-in">
  <div class="table-card-header">
    <div class="table-title">
      🧾 Riwayat Transaksi
      <span class="table-count-pill" id="rowCount">{{ $orders->count() }} transaksi</span>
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
          <td style="font-size:12px;color:var(--text-muted)">
            {{ $order->service_type === 'kirim_barang' ? '📦 Kirim Barang' : '👥 Antar Orang' }}
          </td>
          <td><span class="td-dest">{{ $order->destination }}</span></td>
          <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>
          <td style="font-size:12px;color:var(--text-muted);white-space:nowrap">
            {{ $order->created_at->format('d M Y') }}<br>
            <span style="font-size:11px">{{ $order->created_at->format('H:i') }}</span>
          </td>
          <td>
            @if($st === 'selesai')
              <span class="status-badge s-selesai">✅ Selesai</span>
            @else
              <span class="status-badge s-batal">❌ Batal</span>
            @endif
          </td>
          <td>
            <a href="{{ route('pesanan.detail', $order->id) }}" class="action-btn">👁️ Detail</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:50px 20px;color:var(--text-muted)">
            <div style="font-size:40px;margin-bottom:12px">📭</div>
            <p style="font-size:13px;margin-bottom:4px;font-weight:700">Belum ada riwayat pesanan.</p>
            <p style="font-size:12px;margin-bottom:16px">Riwayat muncul setelah pesanan selesai atau dibatalkan.</p>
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
    <span>Menampilkan <b id="visibleCount">{{ $orders->count() }}</b> transaksi</span>
  </div>
</div>

@section('scripts')
<script>
  const rows = document.querySelectorAll('.order-row');
  function filterTable() {
    const q       = document.getElementById('searchInput').value.toLowerCase();
    const status  = document.getElementById('statusFilter').value;
    const service = document.getElementById('serviceFilter').value;
    let c = 0;
    rows.forEach(r => {
      const show = r.dataset.search.includes(q)
        && (!status  || r.dataset.status   === status)
        && (!service || r.dataset.service  === service);
      r.style.display = show ? '' : 'none';
      if(show) c++;
    });
    document.getElementById('visibleCount').textContent = c;
    document.getElementById('rowCount').textContent = c + ' transaksi';
  }
  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('statusFilter').addEventListener('change', filterTable);
  document.getElementById('serviceFilter').addEventListener('change', filterTable);
</script>
@endsection
@endsection