@extends('layouts.admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --bg-base:      #F2FBF6;
    --bg-card:      #FFFFFF;
    --bg-hover:     #F0FAF5;
    --border:       #D1F0E0;
    --accent-green: #0CC981;
    --accent-amber: #F59E0B;
    --accent-blue:  #16A34A;
    --accent-pink:  #EC4899;
    --text-primary: #1E2B4A;
    --text-muted:   #6B8F78;
    --text-soft:    #C4CCDF;
    --shadow-sm:    0 1px 4px rgba(22,163,74,0.07);
    --shadow-md:    0 4px 20px rgba(22,163,74,0.10);
    --shadow-lg:    0 8px 32px rgba(22,163,74,0.13);
    --radius:       18px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  .adm-wrap {
    background: var(--bg-base);
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--text-primary);
    padding: 36px 40px;
  }

  /* ─── TOPBAR ─── */
  .adm-topbar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 36px;
  }
  .adm-topbar-left h1 { font-size: 26px; font-weight: 800; letter-spacing: -0.5px; }
  .adm-topbar-left h1 span {
    background: linear-gradient(135deg, var(--accent-blue), #15803D);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .adm-topbar-left p { font-size: 13px; color: var(--text-muted); margin-top: 3px; }
  .live-pill {
    display: flex; align-items: center; gap: 7px;
    background: #fff; border: 1.5px solid var(--border);
    padding: 8px 16px; border-radius: 100px;
    font-size: 12.5px; color: var(--text-muted); font-weight: 500;
    box-shadow: var(--shadow-sm);
  }
  .live-pill .dot {
    width: 8px; height: 8px; background: var(--accent-green);
    border-radius: 50%; animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(12,201,129,0.4); }
    50%      { box-shadow: 0 0 0 6px rgba(12,201,129,0); }
  }

  /* ─── STATS ─── */
  .stats-grid {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 18px; margin-bottom: 24px;
  }
  @media(max-width:1024px){ .stats-grid{ grid-template-columns:repeat(2,1fr); } }
  @media(max-width:600px) { .stats-grid{ grid-template-columns:1fr; } }

  .stat-card {
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); padding: 22px 20px;
    position: relative; overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: transform .22s, box-shadow .22s;
  }
  .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
  .stat-card::after {
    content:''; position:absolute; top:0; left:0; right:0;
    height:4px; border-radius: var(--radius) var(--radius) 0 0;
  }
  .stat-card.green::after { background: linear-gradient(90deg,#0CC981,#34D399); }
  .stat-card.amber::after { background: linear-gradient(90deg,#F59E0B,#FBBF24); }
  .stat-card.blue::after  { background: linear-gradient(90deg,#16A34A,#4ADE80); }
  .stat-card.pink::after  { background: linear-gradient(90deg,#EC4899,#F472B6); }
  .stat-card::before {
    content:''; position:absolute; bottom:-30px; right:-30px;
    width:100px; height:100px; border-radius:50%; opacity:.05;
  }
  .stat-card.green::before { background: var(--accent-green); }
  .stat-card.amber::before { background: var(--accent-amber); }
  .stat-card.blue::before  { background: var(--accent-blue);  }
  .stat-card.pink::before  { background: var(--accent-pink);  }

  .stat-icon {
    width:44px; height:44px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:20px; margin-bottom:16px;
  }
  .stat-card.green .stat-icon { background:#ECFDF5; }
  .stat-card.amber .stat-icon { background:#FFFBEB; }
  .stat-card.blue  .stat-icon { background:#ECFDF5; }
  .stat-card.pink  .stat-icon { background:#FDF2F8; }

  .stat-label { font-size:11.5px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:6px; }
  .stat-value { font-size:32px; font-weight:800; line-height:1; margin-bottom:10px; }
  .stat-value.sm { font-size:21px; }
  .stat-trend { font-size:12px; color:var(--text-muted); display:flex; align-items:center; gap:5px; }
  .trend-up   { color:var(--accent-green); font-weight:700; }
  .trend-down { color:#EF4444; font-weight:700; }

  /* ─── SECTION LABEL ─── */
  .section-label {
    font-size:11px; font-weight:700; letter-spacing:1.2px;
    text-transform:uppercase; color:var(--text-muted);
    margin-bottom:14px; margin-top:4px;
  }

  /* ─── CHARTS ─── */
  .charts-grid {
    display:grid; grid-template-columns:3fr 2fr;
    gap:18px; margin-bottom:24px;
  }
  @media(max-width:900px){ .charts-grid{ grid-template-columns:1fr; } }

  .card {
    background:#fff; border:1.5px solid var(--border);
    border-radius:var(--radius); padding:24px; box-shadow:var(--shadow-sm);
  }
  .card-header {
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:22px;
  }
  .card-title { font-size:15px; font-weight:700; display:flex; align-items:center; gap:8px; }
  .card-pill { font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; }
  .pill-green { background:#ECFDF5; color:#059669; }
  .pill-blue  { background:#ECFDF5; color:#15803D; }
  .pill-amber { background:#FFFBEB; color:#D97706; }

  /* ─── ORDER BAR ─── */
  .order-summary { display:flex; flex-direction:column; gap:14px; }
  .order-day-row { display:grid; grid-template-columns:48px 1fr 36px; align-items:center; gap:12px; }
  .order-day-label { font-size:12px; font-weight:600; color:var(--text-muted); }
  .order-bar-track { background:var(--bg-base); border-radius:100px; height:8px; overflow:hidden; }
  .order-bar-fill {
    height:100%; border-radius:100px;
    background:linear-gradient(90deg,#16A34A,#4ADE80);
    transition:width .9s cubic-bezier(.4,0,.2,1);
  }
  .order-count { font-size:12px; font-weight:700; text-align:right; }

  /* ─── TABLE ─── */
  .table-wrap { overflow-x:auto; }
  table { width:100%; border-collapse:collapse; }
  thead tr th {
    padding:10px 14px; text-align:left; font-size:11px; font-weight:700;
    letter-spacing:0.8px; text-transform:uppercase;
    color:var(--text-muted); border-bottom:1.5px solid var(--border);
    background:var(--bg-base);
  }
  tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#F0FAF4; }
  tbody tr td { padding:13px 14px; font-size:13.5px; }

  .td-user { display:flex; align-items:center; gap:10px; }
  .avatar {
    width:34px; height:34px; border-radius:50%;
    background:linear-gradient(135deg,#16A34A,#4ADE80);
    display:inline-flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:800; color:#fff; flex-shrink:0;
  }
  .td-name  { font-weight:600; font-size:13.5px; }

  .badge { display:inline-block; padding:4px 11px; border-radius:100px; font-size:11px; font-weight:700; }
  .badge-green { background:#ECFDF5; color:#059669; }
  .badge-amber { background:#FFFBEB; color:#D97706; }
  .badge-blue  { background:#ECFDF5; color:#15803D; }
  .badge-red   { background:#FEF2F2; color:#DC2626; }

  /* ══════════════════════════════════════════
     DRIVER REVENUE SECTION
  ══════════════════════════════════════════ */
  .driver-revenue-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 16px;
    margin-top: 4px;
  }

  .dr-card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    box-shadow: var(--shadow-sm);
    transition: transform .2s, box-shadow .2s;
    position: relative;
    overflow: hidden;
  }
  .dr-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
  .dr-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 16px 16px 0 0;
  }
  .dr-card:nth-child(1)::before { background: linear-gradient(90deg,#F59E0B,#FBBF24); }
  .dr-card:nth-child(2)::before { background: linear-gradient(90deg,#9CA3AF,#D1D5DB); }
  .dr-card:nth-child(3)::before { background: linear-gradient(90deg,#B45309,#D97706); }
  .dr-card:nth-child(n+4)::before { background: linear-gradient(90deg,#16A34A,#4ADE80); }

  /* rank badge */
  .dr-rank {
    position: absolute;
    top: 14px; right: 14px;
    width: 26px; height: 26px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 800;
  }
  .dr-card:nth-child(1) .dr-rank { background: #FFFBEB; color: #D97706; }
  .dr-card:nth-child(2) .dr-rank { background: #F3F4F6; color: #6B7280; }
  .dr-card:nth-child(3) .dr-rank { background: #FEF3C7; color: #92400E; }
  .dr-card:nth-child(n+4) .dr-rank { background: #ECFDF5; color: #15803D; }

  .dr-top { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
  .dr-avatar {
    width: 46px; height: 46px; border-radius: 50%;
    background: linear-gradient(135deg,#16A34A,#4ADE80);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; font-weight: 800; color: #fff; flex-shrink: 0;
  }
  .dr-info-name { font-size: 14px; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; }

  /* ✅ CHIP KENDARAAN — lebih menonjol */
  .vehicle-chips { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .chip-vehicle {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 11px; font-weight: 700;
    padding: 3px 9px; border-radius: 100px;
    white-space: nowrap;
  }
  .chip-motor  { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
  .chip-mobil  { background: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA; }
  .chip-lainnya{ background: #F5F3FF; color: #6D28D9; border: 1px solid #DDD6FE; }
  .chip-plate  {
    font-size: 10.5px; font-weight: 700;
    padding: 3px 8px; border-radius: 6px;
    background: #1E2B4A; color: #fff;
    letter-spacing: 0.5px; font-family: monospace;
  }

  .dr-stats {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 10px; margin-bottom: 14px;
  }
  .dr-stat-box {
    background: var(--bg-base);
    border-radius: 10px;
    padding: 10px 12px;
  }
  .dr-stat-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-muted); margin-bottom: 4px; }
  .dr-stat-val   { font-size: 14px; font-weight: 800; color: var(--text-primary); }
  .dr-stat-val.revenue { color: #15803D; }

  /* progress bar */
  .dr-progress-label {
    display: flex; justify-content: space-between;
    font-size: 11px; color: var(--text-muted); margin-bottom: 5px;
  }
  .dr-progress-track {
    background: var(--bg-base);
    border-radius: 100px; height: 6px; overflow: hidden;
  }
  .dr-progress-fill {
    height: 100%; border-radius: 100px;
    background: linear-gradient(90deg,#16A34A,#4ADE80);
    transition: width 1s cubic-bezier(.4,0,.2,1);
  }

  /* empty state */
  .dr-empty {
    text-align: center; padding: 48px 20px; color: var(--text-muted);
    grid-column: 1 / -1;
  }
  .dr-empty .icon { font-size: 42px; margin-bottom: 12px; }
  .dr-empty p { font-size: 13.5px; }

  /* ─── ANIMATIONS ─── */
  .fade-in { opacity:0; transform:translateY(14px); animation:fadeUp .45s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.05s }
  .fade-in:nth-child(2){ animation-delay:.10s }
  .fade-in:nth-child(3){ animation-delay:.15s }
  .fade-in:nth-child(4){ animation-delay:.20s }

  canvas { max-width:100%; }
</style>

<div class="adm-wrap">

  <!-- TOPBAR -->
  <div class="adm-topbar">
    <div class="adm-topbar-left">
      <h1>Admin <span>Dashboard</span></h1>
      <p>Selamat datang kembali! Berikut ringkasan hari ini.</p>
    </div>
    <div class="live-pill">
      <span class="dot"></span>
      Live · {{ now()->format('d M Y, H:i') }}
    </div>
  </div>

  <!-- STATS -->
  <div class="section-label">Ringkasan</div>
  <div class="stats-grid">
    <div class="stat-card green fade-in">
      <div class="stat-icon">🛒</div>
      <div class="stat-label">Total Order</div>
      <div class="stat-value">{{ $orders->count() }}</div>
      <div class="stat-trend"><span class="trend-up">↑ 12%</span> vs minggu lalu</div>
    </div>
    <div class="stat-card amber fade-in">
      <div class="stat-icon">💰</div>
      <div class="stat-label">Pendapatan</div>
      <div class="stat-value sm">Rp {{ number_format($totalRevenue) }}</div>
      <div class="stat-trend"><span class="trend-up">↑ 8%</span> vs minggu lalu</div>
    </div>
    <div class="stat-card blue fade-in">
      <div class="stat-icon">🚗</div>
      <div class="stat-label">Driver Aktif</div>
      <div class="stat-value">{{ $drivers->count() }}</div>
      <div class="stat-trend"><span class="trend-down">↓ 2</span> vs kemarin</div>
    </div>
    <div class="stat-card pink fade-in">
      <div class="stat-icon">👤</div>
      <div class="stat-label">Customer</div>
      <div class="stat-value">{{ $customers->count() }}</div>
      <div class="stat-trend"><span class="trend-up">↑ 24</span> baru minggu ini</div>
    </div>
  </div>

  <!-- CHARTS -->
  <div class="section-label">Grafik Mingguan</div>
  <div class="charts-grid">
    <div class="card">
      <div class="card-header">
        <div class="card-title">📈 Pendapatan Mingguan</div>
        <span class="card-pill pill-green">7 Hari Terakhir</span>
      </div>
      <canvas id="revenueChart" height="95"></canvas>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="card-title">📦 Jumlah Order</div>
        <span class="card-pill pill-blue">Per Hari</span>
      </div>
      <div class="order-summary" id="orderBars"></div>
    </div>
  </div>


  {{-- SECTION: PENDAPATAN PER DRIVER --}}
  <div class="section-label">Pendapatan per Driver</div>
  <div class="card" style="margin-bottom:24px;">
    <div class="card-header">
      <div class="card-title">🚚 Kontribusi Pendapatan Driver</div>
      <span class="card-pill pill-amber">
        {{ isset($driverRevenue) ? $driverRevenue->count() : $drivers->count() }} Driver
      </span>
    </div>

    @php
      $hasDriverRevenue = isset($driverRevenue) && $driverRevenue->count() > 0;
      $totalRev = $hasDriverRevenue ? $driverRevenue->sum('total_revenue') : $totalRevenue;
    @endphp

    <div class="driver-revenue-grid">

      @if($hasDriverRevenue)
        {{-- Mode 1: Ada relasi driver_id di tabel orders --}}
        @foreach($driverRevenue as $index => $dr)
          @php
            $driverName  = $dr->driver->name ?? 'Driver #'.$dr->driver_id;
            $vehicleType = $dr->driver->vehicle_type ?? null;
            $plateNumber = $dr->driver->plate_number ?? null;
            $pct         = $totalRev > 0 ? round($dr->total_revenue / $totalRev * 100, 1) : 0;
            $rankLabel   = match($index) { 0=>'🥇', 1=>'🥈', 2=>'🥉', default=>($index+1) };
          @endphp
          <div class="dr-card">
            <div class="dr-rank">{{ $rankLabel }}</div>
            <div class="dr-top">
              <div class="dr-avatar">{{ strtoupper(substr($driverName, 0, 1)) }}</div>
              <div>
                <div class="dr-info-name">{{ $driverName }}</div>
                <div class="vehicle-chips">
                  {{-- ✅ Chip jenis kendaraan --}}
                  @if($vehicleType === 'motor')
                    <span class="chip-vehicle chip-motor">🏍️ Motor</span>
                  @elseif($vehicleType === 'mobil')
                    <span class="chip-vehicle chip-mobil">🚗 Mobil</span>
                  @else
                    <span class="chip-vehicle chip-lainnya">🚘 {{ $vehicleType ? ucfirst($vehicleType) : 'Kendaraan' }}</span>
                  @endif
                  {{-- ✅ Plat nomor --}}
                  @if($plateNumber)
                    <span class="chip-plate">{{ strtoupper($plateNumber) }}</span>
                  @endif
                </div>
              </div>
            </div>
            <div class="dr-stats">
              <div class="dr-stat-box">
                <div class="dr-stat-label">Pendapatan</div>
                <div class="dr-stat-val revenue">Rp {{ number_format($dr->total_revenue) }}</div>
              </div>
              <div class="dr-stat-box">
                <div class="dr-stat-label">Total Order</div>
                <div class="dr-stat-val">{{ $dr->total_order }} order</div>
              </div>
            </div>
            <div class="dr-progress-label">
              <span>Kontribusi</span>
              <span>{{ $pct }}%</span>
            </div>
            <div class="dr-progress-track">
              <div class="dr-progress-fill" style="width:0%" data-width="{{ $pct }}%"></div>
            </div>
          </div>
        @endforeach

      @else
        {{-- Mode 2: Tampilkan daftar driver --}}
        @forelse($drivers->where('status', 1) as $index => $driver)
          @php
            $vehicleType = $driver->vehicle_type ?? null;
            $plateNumber = $driver->plate_number ?? null;
            $rankLabel   = match($index) { 0=>'🥇', 1=>'🥈', 2=>'🥉', default=>($index+1) };
          @endphp
          <div class="dr-card">
            <div class="dr-rank">{{ $rankLabel }}</div>
            <div class="dr-top">
              <div class="dr-avatar">{{ strtoupper(substr($driver->name, 0, 1)) }}</div>
              <div>
                <div class="dr-info-name">{{ $driver->name }}</div>
                <div class="vehicle-chips">
                  {{-- ✅ Chip jenis kendaraan --}}
                  @if($vehicleType === 'motor')
                    <span class="chip-vehicle chip-motor">🏍️ Motor</span>
                  @elseif($vehicleType === 'mobil')
                    <span class="chip-vehicle chip-mobil">🚗 Mobil</span>
                  @elseif($vehicleType)
                    <span class="chip-vehicle chip-lainnya">🚘 {{ ucfirst($vehicleType) }}</span>
                  @else
                    <span class="chip-vehicle chip-lainnya">— Belum diset</span>
                  @endif
                  {{-- ✅ Plat nomor --}}
                  @if($plateNumber)
                    <span class="chip-plate">{{ strtoupper($plateNumber) }}</span>
                  @endif
                </div>
              </div>
            </div>
            <div class="dr-stats">
              <div class="dr-stat-box">
                <div class="dr-stat-label">Status</div>
                <div class="dr-stat-val" style="color:#15803D;">✅ Aktif</div>
              </div>
              <div class="dr-stat-box">
                <div class="dr-stat-label">Bergabung</div>
                <div class="dr-stat-val" style="font-size:12px;">
                  {{ \Carbon\Carbon::parse($driver->created_at)->format('d M Y') }}
                </div>
              </div>
            </div>
            <div class="dr-progress-label">
              <span>Kapasitas</span>
              <span>Siap Antar</span>
            </div>
            <div class="dr-progress-track">
              <div class="dr-progress-fill" style="width:100%"></div>
            </div>
          </div>
        @empty
          <div class="dr-empty">
            <div class="icon">🚗</div>
            <p>Belum ada driver aktif.</p>
          </div>
        @endforelse
      @endif

    </div>
  </div>

</div><!-- /adm-wrap -->


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const revenueData = @json($revenueData);
const orderData   = @json($orderData);

const days   = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
const labels = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];

const revenueValues = days.map(d => revenueData[d] ?? 0);
const orderValues   = days.map(d => orderData[d]   ?? 0);
const maxOrders     = Math.max(...orderValues, 1);

/* ── REVENUE CHART ── */
new Chart(document.getElementById('revenueChart'), {
  type: 'line',
  data: {
    labels,
    datasets: [{
      label: 'Pendapatan',
      data: revenueValues,
      borderColor: '#16A34A',
      borderWidth: 2.5,
      pointBackgroundColor: '#fff',
      pointBorderColor: '#16A34A',
      pointBorderWidth: 2.5,
      pointRadius: 5,
      pointHoverRadius: 8,
      backgroundColor: (ctx) => {
        const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 280);
        g.addColorStop(0, 'rgba(22,163,74,0.15)');
        g.addColorStop(1, 'rgba(22,163,74,0)');
        return g;
      },
      fill: true, tension: 0.42
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#1E2B4A', titleColor: '#8492B4',
        bodyColor: '#fff', padding: 12, cornerRadius: 10,
        callbacks: { label: ctx => '  Rp ' + ctx.parsed.y.toLocaleString('id-ID') }
      }
    },
    scales: {
      x: { grid: { color: '#E7F7EE' }, ticks: { color: '#8492B4', font: { size:12, weight:'600' } } },
      y: {
        grid: { color: '#E7F7EE' },
        ticks: {
          color: '#8492B4', font: { size:11 },
          callback: v => v >= 1000000 ? 'Rp '+(v/1000000).toFixed(1)+'jt' : 'Rp '+v.toLocaleString('id-ID')
        }
      }
    }
  }
});

/* ── ORDER MINI BARS ── */
const container = document.getElementById('orderBars');
days.forEach((day, i) => {
  const pct = (orderValues[i] / maxOrders * 100).toFixed(1);
  const row = document.createElement('div');
  row.className = 'order-day-row';
  row.innerHTML = `
    <span class="order-day-label">${labels[i]}</span>
    <div class="order-bar-track">
      <div class="order-bar-fill" style="width:0%" data-width="${pct}%"></div>
    </div>
    <span class="order-count">${orderValues[i]}</span>
  `;
  container.appendChild(row);
});

/* ── ANIMATE BARS ── */
requestAnimationFrame(() => {
  document.querySelectorAll('.order-bar-fill, .dr-progress-fill').forEach(el => {
    if (el.dataset.width) el.style.width = el.dataset.width;
  });
});
</script>

@endsection