@extends('layouts.driver')
@section('page_title', 'Penghasilan & Komisi')
@section('content')

<style>
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  .earning-hero{background:linear-gradient(135deg,var(--green-600),var(--green-800));border-radius:var(--radius);padding:28px 30px;margin-bottom:20px;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(22,163,74,.28);}
  .earning-hero::before{content:'💰';position:absolute;right:24px;top:50%;transform:translateY(-50%);font-size:80px;opacity:.12;}
  .eh-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.7;margin-bottom:8px;}
  .eh-value{font-size:42px;font-weight:800;letter-spacing:-1px;margin-bottom:8px;}
  .eh-sub{font-size:13px;opacity:.75;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
  .eh-chip{background:rgba(255,255,255,.18);border-radius:100px;padding:3px 12px;font-size:12px;font-weight:700;}

  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:18px 16px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;}
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius)0 0;}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-teal::after{background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}
  .sc-green2::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:10px;}
  .sc-green .stat-icon{background:#DCFCE7;}.sc-teal .stat-icon{background:#CCFBF1;}
  .sc-amber .stat-icon{background:#FFFBEB;}.sc-green2 .stat-icon{background:#DCFCE7;}
  .stat-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--text-muted);margin-bottom:4px;}
  .stat-value{font-size:22px;font-weight:800;color:var(--text-main);}
  .stat-sub{font-size:11.5px;color:var(--text-muted);margin-top:4px;}
  .stat-sub .up{color:var(--green-600);font-weight:700;}

  .pay-split{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px;}
  @media(max-width:600px){.pay-split{grid-template-columns:1fr;}}
  .pay-split-card{border-radius:var(--radius);padding:18px 20px;border:1.5px solid;}
  .pay-split-card.cash{background:#FFFBEB;border-color:#FDE68A;}
  .pay-split-card.online{background:#F0FDF4;border-color:var(--green-100);}
  .psc-icon{font-size:24px;margin-bottom:8px;}
  .psc-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:4px;}
  .pay-split-card.cash  .psc-label{color:#92400E;}
  .pay-split-card.online .psc-label{color:var(--green-700);}
  .psc-value{font-size:22px;font-weight:800;margin-bottom:4px;}
  .pay-split-card.cash  .psc-value{color:#92400E;}
  .pay-split-card.online .psc-value{color:var(--green-600);}
  .psc-sub{font-size:11.5px;font-weight:600;}
  .pay-split-card.cash  .psc-sub{color:#B45309;}
  .pay-split-card.online .psc-sub{color:var(--green-600);}
  .psc-note{font-size:11px;margin-top:6px;padding:5px 10px;border-radius:6px;font-weight:600;}
  .pay-split-card.cash  .psc-note{background:#FEF3C7;color:#92400E;}
  .pay-split-card.online .psc-note{background:var(--green-100);color:var(--green-700);}

  .two-col{display:grid;grid-template-columns:1fr 340px;gap:20px;}
  @media(max-width:1000px){.two-col{grid-template-columns:1fr;}}

  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1.5px solid var(--border);background:var(--bg-base);flex-wrap:wrap;gap:8px;}
  .table-title{font-size:13.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}
  .tab-filter{display:flex;gap:6px;}
  .tab-btn{font-size:11.5px;font-weight:700;padding:4px 12px;border-radius:100px;border:1.5px solid var(--border);background:#fff;color:var(--text-muted);cursor:pointer;transition:all .15s;font-family:'Plus Jakarta Sans',sans-serif;}
  .tab-btn.active.all   {background:var(--green-100);color:var(--green-700);border-color:var(--green-500);}
  .tab-btn.active.cash  {background:#FFFBEB;color:#92400E;border-color:#FDE68A;}
  .tab-btn.active.online{background:var(--green-100);color:var(--green-700);border-color:var(--green-500);}

  .table-wrap{overflow-x:auto;}
  table{width:100%;border-collapse:collapse;}
  thead tr th{padding:10px 16px;font-size:10.5px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--text-muted);text-align:left;background:var(--bg-base);border-bottom:1.5px solid var(--border);white-space:nowrap;}
  tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  tbody tr:last-child{border-bottom:none;}
  tbody tr:hover{background:#F5FDF8;}
  tbody tr td{padding:12px 16px;font-size:13px;color:var(--text-main);vertical-align:middle;}
  .resi-code{font-weight:700;font-size:12px;color:var(--green-700);font-family:monospace;}
  .td-komisi{color:#EF4444;font-weight:700;font-size:12.5px;}
  .td-netto{font-weight:800;color:var(--green-600);}
  .pay-method-badge{display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:100px;}
  .pmb-cash  {background:#FFFBEB;color:#92400E;border:1px solid #FDE68A;}
  .pmb-online{background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}

  .sidebar-right{display:flex;flex-direction:column;gap:16px;}
  .saldo-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .saldo-card-header{padding:14px 18px;border-bottom:1.5px solid var(--border);font-size:13px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:7px;background:var(--bg-base);}
  .saldo-card-body{padding:18px;}
  .saldo-hero{background:linear-gradient(135deg,#F0FDF4,#DCFCE7);border:1.5px solid #DCFCE7;border-radius:12px;padding:16px;margin-bottom:14px;text-align:center;}
  .saldo-hero-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#15803D;margin-bottom:6px;}
  .saldo-hero-value{font-size:30px;font-weight:800;color:#15803D;}
  .saldo-hero-sub{font-size:11px;color:#16A34A;margin-top:5px;}
  .detail-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border);font-size:12.5px;}
  .detail-row:last-child{border-bottom:none;}
  .detail-key{color:var(--text-muted);font-weight:600;}
  .detail-val{font-weight:800;}
  .dv-green{color:#16A34A;}
  .dv-red{color:#EF4444;}
  .dv-amber{color:#D97706;}
  .pending-withdrawal-info{background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:12px 14px;margin-bottom:12px;font-size:12px;color:#92400E;font-weight:600;display:flex;align-items:flex-start;gap:8px;}
  .btn-tarik{width:100%;padding:12px;border-radius:10px;border:none;background:linear-gradient(135deg,#22C55E,#16A34A);font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(22,163,74,.28);transition:transform .2s;display:flex;align-items:center;justify-content:center;gap:7px;}
  .btn-tarik:hover{transform:translateY(-1px);}
  .btn-tarik:disabled{background:#CBD5E1;box-shadow:none;cursor:not-allowed;transform:none;}
  .wh-item{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);font-size:12px;}
  .wh-item:last-child{border-bottom:none;}
  .wh-amount{font-weight:800;color:var(--text-main);font-size:13px;}
  .wh-date{color:var(--text-muted);font-size:11px;margin-top:1px;}
  .wh-badge{font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:100px;}
  .wh-pending    {background:#FFFBEB;color:#D97706;border:1px solid #FDE68A;}
  .wh-approved   {background:#F0FDF4;color:#15803D;border:1px solid #DCFCE7;}
  .wh-transferred{background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}
  .wh-rejected   {background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;}

  /* Modal */
  .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px);}
  .modal-overlay.open{display:flex;}
  .modal-box{background:#fff;border-radius:20px;max-width:460px;width:94%;box-shadow:0 24px 72px rgba(0,0,0,.22);animation:popIn .25s cubic-bezier(.34,1.56,.64,1) forwards;overflow:hidden;}
  @keyframes popIn{from{opacity:0;transform:scale(.92) translateY(16px);}to{opacity:1;transform:scale(1) translateY(0);}}
  .modal-header{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1.5px solid var(--border);background:var(--bg-base);}
  .modal-header h2{font-size:16px;font-weight:800;}
  .modal-close{width:28px;height:28px;border-radius:50%;border:none;background:transparent;font-size:16px;cursor:pointer;color:var(--text-muted);display:flex;align-items:center;justify-content:center;}
  .modal-close:hover{background:var(--green-100);}
  .modal-body{padding:20px 22px;}
  .modal-footer{padding:14px 22px 20px;border-top:1.5px solid var(--border);display:flex;gap:10px;}
  .form-group{margin-bottom:14px;}
  .form-label{font-size:12px;font-weight:700;color:var(--text-main);margin-bottom:6px;display:block;}
  .form-input{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;transition:border-color .2s;background:#fff;}
  .form-input:focus{border-color:#22C55E;box-shadow:0 0 0 3px rgba(22,163,74,.12);}
  .form-hint{font-size:11px;color:var(--text-muted);margin-top:4px;}
  .form-select{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;background:#fff;cursor:pointer;}
  .form-select:focus{border-color:#22C55E;}
  .saldo-available-box{background:linear-gradient(135deg,#F0FDF4,#DCFCE7);border:1.5px solid #DCFCE7;border-radius:10px;padding:12px 14px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;}
  .sab-label{font-size:11px;font-weight:700;color:#15803D;text-transform:uppercase;letter-spacing:.5px;}
  .sab-value{font-size:18px;font-weight:800;color:#15803D;}
  .btn-submit-tarik{flex:2;padding:11px;border-radius:10px;border:none;background:linear-gradient(135deg,#22C55E,#16A34A);color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 12px rgba(22,163,74,.25);transition:transform .2s;}
  .btn-submit-tarik:hover{transform:translateY(-1px);}
  .btn-cancel-modal{flex:1;padding:11px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg-base);color:var(--text-muted);font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;cursor:pointer;}

  /* Alert */
  .alert-success{background:#F0FDF4;border:2px solid #22C55E;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:13px;font-weight:600;color:#15803D;display:flex;align-items:center;gap:10px;box-shadow:0 4px 16px rgba(22,163,74,.15);animation:slideDown .4s ease;}
  .alert-error{background:#FEF2F2;border:2px solid #EF4444;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:13px;font-weight:600;color:#DC2626;display:flex;align-items:center;gap:10px;animation:slideDown .4s ease;}
  @keyframes slideDown{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}.fade-in:nth-child(4){animation-delay:.16s}
</style>

@php
  use App\Http\Controllers\WithdrawalController;
  use App\Models\Withdrawal;

  $cashMethods  = ['cash', 'tunai', 'cod'];
  $komisiPct    = 20;
  $completed    = $orders->where('status', 'selesai');

  $ordersCash   = $completed->filter(fn($o) => in_array(strtolower($o->payment_method ?? 'cash'), $cashMethods));
  $ordersOnline = $completed->filter(fn($o) => !in_array(strtolower($o->payment_method ?? 'cash'), $cashMethods));

  $brutoCash    = $ordersCash->sum('price');
  $brutoOnline  = $ordersOnline->sum('price');
  $totalBruto   = $completed->sum('price');

  $komisiCash   = $brutoCash   * $komisiPct / 100;
  $komisiOnline = $brutoOnline * $komisiPct / 100;
  $totalKomisi  = $totalBruto  * $komisiPct / 100;

  $nettoCash    = $brutoCash   - $komisiCash;
  $nettoOnline  = $brutoOnline - $komisiOnline;
  $totalNetto   = $totalBruto  - $totalKomisi;

  $saldoTersedia = WithdrawalController::getAvailableSaldo(auth()->id());
  $hasPending    = Withdrawal::where('driver_id', auth()->id())->where('status', 'pending')->exists();
  $withdrawals   = Withdrawal::where('driver_id', auth()->id())->latest()->take(5)->get();
@endphp

{{-- ✅ ALERT — tampil di atas, auto scroll ke sini --}}
@if(session('success'))
  <div class="alert-success" id="alertBox">
    <span style="font-size:20px">✅</span>
    <div style="flex:1">{{ session('success') }}</div>
    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;color:#15803D;line-height:1">×</button>
  </div>
@endif
@if(session('error'))
  <div class="alert-error" id="alertBox">
    <span style="font-size:20px">❌</span>
    <div style="flex:1">{{ session('error') }}</div>
    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;color:#DC2626;line-height:1">×</button>
  </div>
@endif

<div class="page-header fade-in">
  <div>
    <h1>💰 Penghasilan & Komisi</h1>
    <p>Rekap pendapatan, komisi, dan saldo yang bisa ditarik</p>
  </div>
</div>

<div class="earning-hero fade-in">
  <div class="eh-label">Total Penghasilan Bersih</div>
  <div class="eh-value">Rp {{ number_format($totalNetto) }}</div>
  <div class="eh-sub">
    <span class="eh-chip">✅ {{ $completed->count() }} order selesai</span>
    <span class="eh-chip">💵 {{ $ordersCash->count() }} tunai</span>
    <span class="eh-chip">📱 {{ $ordersOnline->count() }} online</span>
    <span class="eh-chip">📊 Komisi {{ $komisiPct }}%</span>
  </div>
</div>

<div class="pay-split fade-in">
  <div class="pay-split-card cash">
    <div class="psc-icon">💵</div>
    <div class="psc-label">Pembayaran Tunai (Cash)</div>
    <div class="psc-value">Rp {{ number_format($nettoCash) }}</div>
    <div class="psc-sub">{{ $ordersCash->count() }} transaksi · Bruto Rp {{ number_format($brutoCash) }}</div>
    <div class="psc-note">⚠️ Diterima langsung — tidak bisa ditarik via sistem</div>
  </div>
  <div class="pay-split-card online">
    <div class="psc-icon">📱</div>
    <div class="psc-label">Pembayaran Online</div>
    <div class="psc-value">Rp {{ number_format($nettoOnline) }}</div>
    <div class="psc-sub">{{ $ordersOnline->count() }} transaksi · Bruto Rp {{ number_format($brutoOnline) }}</div>
    <div class="psc-note">✅ Masuk saldo — dapat ditarik via sistem</div>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card sc-green fade-in">
    <div class="stat-icon">💵</div>
    <div class="stat-label">Pendapatan Kotor</div>
    <div class="stat-value" style="font-size:18px">Rp {{ number_format($totalBruto) }}</div>
    <div class="stat-sub">Sebelum komisi</div>
  </div>
  <div class="stat-card sc-amber fade-in">
    <div class="stat-icon">📊</div>
    <div class="stat-label">Komisi Platform</div>
    <div class="stat-value" style="font-size:18px">Rp {{ number_format($totalKomisi) }}</div>
    <div class="stat-sub">{{ $komisiPct }}% dari bruto</div>
  </div>
  <div class="stat-card sc-teal fade-in">
    <div class="stat-icon">✅</div>
    <div class="stat-label">Order Selesai</div>
    <div class="stat-value">{{ $completed->count() }}</div>
    <div class="stat-sub"><span class="up">{{ $ordersOnline->count() }} online</span></div>
  </div>
  <div class="stat-card sc-green2 fade-in">
    <div class="stat-icon">🏦</div>
    <div class="stat-label">Saldo Bisa Ditarik</div>
    <div class="stat-value" style="font-size:18px;color:#16A34A">Rp {{ number_format($saldoTersedia) }}</div>
    <div class="stat-sub">Sudah dikurangi penarikan</div>
  </div>
</div>

<div class="two-col">

  <div class="table-card fade-in">
    <div class="table-card-header">
      <div class="table-title">
        🧾 Riwayat Penghasilan
        <span class="pill" id="tableCountPill">{{ $completed->count() }} transaksi</span>
      </div>
      <div class="tab-filter">
        <button class="tab-btn active all"   onclick="filterTab('all',this)">Semua</button>
        <button class="tab-btn cash"         onclick="filterTab('cash',this)">💵 Tunai</button>
        <button class="tab-btn online"       onclick="filterTab('online',this)">📱 Online</button>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Resi</th><th>Customer</th><th>Metode</th>
            <th>Harga</th><th>Komisi</th><th>Bersih</th><th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @forelse($completed as $order)
          @php
            $isCash      = in_array(strtolower($order->payment_method ?? 'cash'), $cashMethods);
            $methodLabel = $isCash ? 'Tunai' : ucfirst($order->payment_method ?? 'Online');
            $methodIcon  = $isCash ? '💵' : match(strtolower($order->payment_method ?? '')) {
              'transfer'         => '💳',
              'qris'             => '📱',
              'ewallet','wallet' => '👛',
              default            => '📱',
            };
            $k = $order->price * $komisiPct / 100;
            $n = $order->price - $k;
          @endphp
          <tr class="order-row" data-type="{{ $isCash ? 'cash' : 'online' }}">
            <td><span class="resi-code">{{ $order->resi ?? '#'.str_pad($order->id,5,'0',STR_PAD_LEFT) }}</span></td>
            <td style="font-size:12.5px">{{ $order->user->name ?? '-' }}</td>
            <td>
              <span class="pay-method-badge {{ $isCash ? 'pmb-cash' : 'pmb-online' }}">
                {{ $methodIcon }} {{ $methodLabel }}
              </span>
            </td>
            <td style="font-weight:700">Rp {{ number_format($order->price) }}</td>
            <td><span class="td-komisi">-Rp {{ number_format($k) }}</span></td>
            <td><span class="td-netto">Rp {{ number_format($n) }}</span></td>
            <td style="font-size:12px;color:var(--text-muted);white-space:nowrap">
              {{ $order->updated_at->format('d M Y') }}<br>
              <span style="font-size:11px">{{ $order->updated_at->format('H:i') }}</span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">
              <div style="font-size:36px;margin-bottom:10px">💸</div>
              <p>Belum ada penghasilan</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="sidebar-right">

    <div class="saldo-card fade-in">
      <div class="saldo-card-header">💳 Saldo & Penarikan</div>
      <div class="saldo-card-body">
        <div class="saldo-hero">
          <div class="saldo-hero-label">Saldo Tersedia</div>
          <div class="saldo-hero-value">Rp {{ number_format($saldoTersedia) }}</div>
          <div class="saldo-hero-sub">Dari transaksi online setelah komisi</div>
        </div>

        @if($hasPending)
          <div class="pending-withdrawal-info">
            <span style="font-size:16px;flex-shrink:0">⏳</span>
            <div>Ada permintaan penarikan yang sedang diproses admin. Tunggu hingga selesai.</div>
          </div>
        @endif

        <div style="margin-bottom:14px">
          <div class="detail-row">
            <span class="detail-key">Bruto Online</span>
            <span class="detail-val dv-green">Rp {{ number_format($brutoOnline) }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-key">Komisi ({{ $komisiPct }}%)</span>
            <span class="detail-val dv-red">- Rp {{ number_format($komisiOnline) }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-key">Sudah Ditarik</span>
            <span class="detail-val dv-red">- Rp {{ number_format($nettoOnline - $saldoTersedia) }}</span>
          </div>
          <div class="detail-row" style="border-top:2px solid var(--border);margin-top:4px;padding-top:10px">
            <span class="detail-key" style="font-weight:800;color:var(--text-main)">Saldo Tersedia</span>
            <span class="detail-val dv-green" style="font-size:15px">Rp {{ number_format($saldoTersedia) }}</span>
          </div>
        </div>

        <button class="btn-tarik"
          {{ ($saldoTersedia <= 0 || $hasPending) ? 'disabled' : '' }}
          onclick="openWithdrawModal()">
          💸 Tarik Saldo
        </button>
      </div>
    </div>

    <div class="saldo-card fade-in">
      <div class="saldo-card-header">📋 Riwayat Penarikan</div>
      <div class="saldo-card-body" style="padding:14px 18px">
        @forelse($withdrawals as $wd)
        <div class="wh-item">
          <div>
            <div class="wh-amount">Rp {{ number_format($wd->amount) }}</div>
            <div class="wh-date">{{ $wd->bank_name }} · {{ $wd->created_at->format('d M Y') }}</div>
          </div>
          <span class="wh-badge wh-{{ $wd->status }}">
            {{ match($wd->status) {
              'pending'     => '⏳ Proses',
              'approved'    => '✅ Disetujui',
              'transferred' => '💸 Cair',
              'rejected'    => '❌ Ditolak',
              default       => $wd->status,
            } }}
          </span>
        </div>
        @empty
        <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:13px">
          <div style="font-size:28px;margin-bottom:6px">📭</div>
          Belum ada riwayat penarikan
        </div>
        @endforelse
      </div>
    </div>

  </div>
</div>


{{-- ══════════════════════════════════
     MODAL TARIK SALDO
     FIX: form + tombol submit ada di dalam satu <form>
══════════════════════════════════ --}}
<div class="modal-overlay" id="withdrawModal">
  <div class="modal-box">
    <div class="modal-header">
      <h2>💸 Tarik Saldo</h2>
      <button type="button" class="modal-close" onclick="closeModal()">✕</button>
    </div>

    {{-- ✅ FIX: form membungkus SEMUA termasuk modal-footer --}}
    <form action="{{ route('driver.withdrawal.store') }}" method="POST" id="withdrawForm">
      @csrf

      <div class="modal-body">
        <div class="saldo-available-box">
          <div>
            <div class="sab-label">Saldo Tersedia</div>
            <div class="sab-value">Rp {{ number_format($saldoTersedia) }}</div>
          </div>
          <span style="font-size:28px">💰</span>
        </div>

        <div class="form-group">
          <label class="form-label">Jumlah Penarikan <span style="color:#EF4444">*</span></label>
          <input type="number" name="amount" class="form-input"
            placeholder="Contoh: 150000"
            min="10000" max="{{ $saldoTersedia }}"
            value="{{ old('amount') }}" required>
          <div class="form-hint">Minimal Rp 10.000 · Maksimal Rp {{ number_format($saldoTersedia) }}</div>
        </div>

        <div class="form-group">
          <label class="form-label">Bank / E-Wallet <span style="color:#EF4444">*</span></label>
          <select name="bank_name" class="form-select" required>
            <option value="">-- Pilih --</option>
            <optgroup label="Bank">
              <option value="BRI">BRI</option>
              <option value="BCA">BCA</option>
              <option value="Mandiri">Mandiri</option>
              <option value="BNI">BNI</option>
              <option value="BSI">BSI</option>
              <option value="CIMB Niaga">CIMB Niaga</option>
            </optgroup>
            <optgroup label="E-Wallet">
              <option value="GoPay">GoPay</option>
              <option value="OVO">OVO</option>
              <option value="DANA">DANA</option>
              <option value="ShopeePay">ShopeePay</option>
            </optgroup>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Nomor Rekening / Akun <span style="color:#EF4444">*</span></label>
          <input type="text" name="account_number" class="form-input"
            placeholder="Contoh: 0812-3456-7890"
            value="{{ old('account_number') }}" required>
        </div>

        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Nama Pemilik Rekening <span style="color:#EF4444">*</span></label>
          <input type="text" name="account_name" class="form-input"
            placeholder="Sesuai rekening"
            value="{{ old('account_name', auth()->user()->name) }}" required>
          <div class="form-hint">Pastikan nama sesuai dengan rekening tujuan.</div>
        </div>
      </div>

      {{-- ✅ FIX: tombol submit ada di DALAM form --}}
      <div class="modal-footer">
        <button type="button" class="btn-cancel-modal" onclick="closeModal()">Batal</button>
        <button type="submit" class="btn-submit-tarik">
          💸 Ajukan Penarikan
        </button>
      </div>

    </form>
  </div>
</div>


<script>
  function filterTab(type, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active','all','cash','online'));
    btn.classList.add('active', type);
    let count = 0;
    document.querySelectorAll('.order-row').forEach(row => {
      const show = type === 'all' || row.dataset.type === type;
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    document.getElementById('tableCountPill').textContent = count + ' transaksi';
  }

  function openWithdrawModal() {
    document.getElementById('withdrawModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('withdrawModal').classList.remove('open');
    document.body.style.overflow = '';
  }

  // ✅ FIX: klik overlay hanya tutup modal jika klik tepat di overlay (bukan isi modal)
  document.getElementById('withdrawModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });

  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  // ✅ Auto scroll ke alert & auto dismiss setelah 6 detik
  window.addEventListener('DOMContentLoaded', () => {
    const alert = document.getElementById('alertBox');
    if (alert) {
      alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
      setTimeout(() => {
        alert.style.transition = 'opacity 0.6s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 600);
      }, 6000);
    }
  });
</script>

@endsection