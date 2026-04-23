@extends('layouts.driver')
@section('page_title', 'Penghasilan & Komisi')
@section('content')

<style>
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  /* HERO */
  .earning-hero{background:linear-gradient(135deg,var(--green-600),var(--green-800));border-radius:var(--radius);padding:28px 30px;margin-bottom:20px;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(22,163,74,.28);}
  .earning-hero::before{content:'💰';position:absolute;right:24px;top:50%;transform:translateY(-50%);font-size:80px;opacity:.12;}
  .earning-hero::after{content:'';position:absolute;top:-40px;left:-40px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.04);}
  .eh-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.7;margin-bottom:8px;}
  .eh-value{font-size:42px;font-weight:800;letter-spacing:-1px;margin-bottom:8px;}
  .eh-sub{font-size:13px;opacity:.75;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
  .eh-chip{background:rgba(255,255,255,.18);border-radius:100px;padding:3px 12px;font-size:12px;font-weight:700;}

  /* STATS */
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:18px 16px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;}
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0;}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-teal::after{background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}
  .sc-blue::after{background:linear-gradient(90deg,#3B82F6,#60A5FA);}
  .sc-red::after{background:linear-gradient(90deg,#EF4444,#F87171);}
  .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:10px;}
  .sc-green .stat-icon{background:#DCFCE7;} .sc-teal .stat-icon{background:#CCFBF1;}
  .sc-amber .stat-icon{background:#FFFBEB;} .sc-blue  .stat-icon{background:#EFF6FF;}
  .sc-red   .stat-icon{background:#FEF2F2;}
  .stat-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--text-muted);margin-bottom:4px;}
  .stat-value{font-size:22px;font-weight:800;color:var(--text-main);}
  .stat-sub{font-size:11.5px;color:var(--text-muted);margin-top:4px;}
  .stat-sub .up{color:var(--green-600);font-weight:700;}
  .stat-sub .down{color:#EF4444;font-weight:700;}

  /* PAYMENT TYPE BANNER */
  .pay-split{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px;}
  @media(max-width:600px){.pay-split{grid-template-columns:1fr;}}
  .pay-split-card{border-radius:var(--radius);padding:18px 20px;border:1.5px solid;}
  .pay-split-card.cash{background:#FFFBEB;border-color:#FDE68A;}
  .pay-split-card.online{background:#EFF6FF;border-color:#BFDBFE;}
  .psc-icon{font-size:24px;margin-bottom:8px;}
  .psc-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:4px;}
  .pay-split-card.cash  .psc-label{color:#92400E;}
  .pay-split-card.online .psc-label{color:#1D4ED8;}
  .psc-value{font-size:22px;font-weight:800;margin-bottom:4px;}
  .pay-split-card.cash  .psc-value{color:#92400E;}
  .pay-split-card.online .psc-value{color:#1D4ED8;}
  .psc-sub{font-size:11.5px;font-weight:600;}
  .pay-split-card.cash  .psc-sub{color:#B45309;}
  .pay-split-card.online .psc-sub{color:#2563EB;}
  .psc-note{font-size:11px;margin-top:6px;padding:5px 10px;border-radius:6px;font-weight:600;}
  .pay-split-card.cash  .psc-note{background:#FEF3C7;color:#92400E;}
  .pay-split-card.online .psc-note{background:#DBEAFE;color:#1D4ED8;}

  /* 2 COL */
  .two-col{display:grid;grid-template-columns:1fr 320px;gap:20px;}
  @media(max-width:1000px){.two-col{grid-template-columns:1fr;}}

  /* TABLE */
  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1.5px solid var(--border);background:var(--bg-base);flex-wrap:wrap;gap:8px;}
  .table-title{font-size:13.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}

  /* Tab filter */
  .tab-filter{display:flex;gap:6px;}
  .tab-btn{font-size:11.5px;font-weight:700;padding:4px 12px;border-radius:100px;border:1.5px solid var(--border);background:#fff;color:var(--text-muted);cursor:pointer;transition:all .15s;font-family:'Plus Jakarta Sans',sans-serif;}
  .tab-btn.active.all    {background:var(--green-100);color:var(--green-700);border-color:var(--green-500);}
  .tab-btn.active.cash   {background:#FFFBEB;color:#92400E;border-color:#FDE68A;}
  .tab-btn.active.online {background:#EFF6FF;color:#1D4ED8;border-color:#BFDBFE;}

  .table-wrap{overflow-x:auto;}
  table{width:100%;border-collapse:collapse;}
  thead tr th{padding:10px 16px;font-size:10.5px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--text-muted);text-align:left;background:var(--bg-base);border-bottom:1.5px solid var(--border);white-space:nowrap;}
  tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  tbody tr:last-child{border-bottom:none;}
  tbody tr:hover{background:#F5FDF8;}
  tbody tr td{padding:12px 16px;font-size:13px;color:var(--text-main);vertical-align:middle;}
  .resi-code{font-weight:700;font-size:12px;color:var(--green-700);font-family:monospace;}
  .td-price{font-weight:700;color:var(--text-main);}
  .td-komisi{color:#EF4444;font-weight:700;font-size:12.5px;}
  .td-netto{font-weight:800;color:var(--green-600);}

  /* Payment method badge in table */
  .pay-method-badge{display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:100px;}
  .pmb-cash  {background:#FFFBEB;color:#92400E;border:1px solid #FDE68A;}
  .pmb-online{background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;}

  /* KOMISI CARD */
  .komisi-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;position:sticky;top:20px;}
  .komisi-header{padding:16px 20px;border-bottom:1.5px solid var(--border);font-size:13.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;background:var(--bg-base);}
  .komisi-body{padding:20px;}
  .komisi-row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);}
  .komisi-row:last-child{border-bottom:none;}
  .komisi-key{font-size:12.5px;color:var(--text-muted);font-weight:600;}
  .komisi-val{font-size:13px;font-weight:800;color:var(--text-main);}
  .komisi-val.green{color:var(--green-600);}
  .komisi-val.red{color:#EF4444;}
  .komisi-val.blue{color:#2563EB;}
  .komisi-val.amber{color:#D97706;}

  /* Saldo tarik box */
  .saldo-box{background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border:1.5px solid #BFDBFE;border-radius:12px;padding:16px;margin-bottom:16px;}
  .saldo-box-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#1D4ED8;margin-bottom:6px;}
  .saldo-box-value{font-size:26px;font-weight:800;color:#1D4ED8;}
  .saldo-box-note{font-size:11px;color:#2563EB;margin-top:6px;line-height:1.5;}

  /* Cash info box */
  .cash-info-box{background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:12px 14px;margin-bottom:14px;}
  .cash-info-box p{font-size:12px;color:#92400E;font-weight:600;line-height:1.6;}

  .withdraw-btn{width:100%;padding:12px;border-radius:10px;border:none;background:linear-gradient(135deg,#3B82F6,#2563EB);font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(59,130,246,.3);transition:transform .2s,box-shadow .2s;}
  .withdraw-btn:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(59,130,246,.38);}
  .withdraw-btn:disabled{background:#CBD5E1;box-shadow:none;cursor:not-allowed;transform:none;}

  .divider{height:1px;background:var(--border);margin:14px 0;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s} .fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s} .fade-in:nth-child(4){animation-delay:.16s}
</style>

@php
  $completed = $orders->where('status', 'selesai');
  $komisiPct = 20;

  // Pisahkan berdasarkan metode pembayaran
  // Asumsi field: $order->payment_method
  // Nilai tunai: 'cash', 'tunai', 'cod'
  // Nilai online: 'transfer', 'qris', 'ewallet', 'wallet', dsb
  $cashMethods   = ['cash', 'tunai', 'cod'];
  $ordersCash    = $completed->filter(fn($o) => in_array(strtolower($o->payment_method ?? 'cash'), $cashMethods));
  $ordersOnline  = $completed->filter(fn($o) => !in_array(strtolower($o->payment_method ?? 'cash'), $cashMethods));

  // Total bruto masing-masing
  $brutoCash   = $ordersCash->sum('price');
  $brutoOnline = $ordersOnline->sum('price');
  $totalBruto  = $completed->sum('price');

  // Komisi platform
  $komisiCash   = $brutoCash   * $komisiPct / 100;
  $komisiOnline = $brutoOnline * $komisiPct / 100;
  $totalKomisi  = $totalBruto  * $komisiPct / 100;

  // Bersih
  $nettoCash   = $brutoCash   - $komisiCash;
  $nettoOnline = $brutoOnline - $komisiOnline;
  $totalNetto  = $totalBruto  - $totalKomisi;

  // Yang bisa ditarik = hanya dari transaksi online (sudah masuk sistem)
  $saldoBisTarik = $nettoOnline;
@endphp

<div class="page-header fade-in">
  <div>
    <h1>💰 Penghasilan & Komisi</h1>
    <p>Rekap pendapatan, komisi, dan saldo yang bisa ditarik</p>
  </div>
</div>

{{-- HERO --}}
<div class="earning-hero fade-in">
  <div class="eh-label">Total Penghasilan Bersih</div>
  <div class="eh-value">Rp {{ number_format($totalNetto) }}</div>
  <div class="eh-sub">
    <span class="eh-chip">✅ {{ $completed->count() }} order selesai</span>
    <span class="eh-chip">💵 {{ $ordersCash->count() }} tunai</span>
    <span class="eh-chip">📱 {{ $ordersOnline->count() }} online</span>
    <span class="eh-chip">📊 Komisi {{ $komisiPct }}% dipotong</span>
  </div>
</div>

{{-- SPLIT TUNAI VS ONLINE --}}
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
    <div class="psc-label">Pembayaran Online (Transfer / QRIS / E-Wallet)</div>
    <div class="psc-value">Rp {{ number_format($nettoOnline) }}</div>
    <div class="psc-sub">{{ $ordersOnline->count() }} transaksi · Bruto Rp {{ number_format($brutoOnline) }}</div>
    <div class="psc-note">✅ Masuk saldo — dapat ditarik via sistem</div>
  </div>
</div>

{{-- STATS --}}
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
    <div class="stat-sub"><span class="up">{{ $ordersOnline->count() }} online</span> · <span class="down">{{ $ordersCash->count() }} tunai</span></div>
  </div>
  <div class="stat-card sc-blue fade-in">
    <div class="stat-icon">🏦</div>
    <div class="stat-label">Saldo Bisa Ditarik</div>
    <div class="stat-value" style="font-size:18px;color:#2563EB">Rp {{ number_format($saldoBisTarik) }}</div>
    <div class="stat-sub">Hanya dari transaksi online</div>
  </div>
</div>

<div class="two-col">

  {{-- TABEL RIWAYAT --}}
  <div class="table-card fade-in">
    <div class="table-card-header">
      <div class="table-title">
        🧾 Riwayat Penghasilan
        <span class="pill" id="tableCountPill">{{ $completed->count() }} transaksi</span>
      </div>
      <div class="tab-filter">
        <button class="tab-btn active all"    onclick="filterTab('all',this)">Semua</button>
        <button class="tab-btn cash"          onclick="filterTab('cash',this)">💵 Tunai</button>
        <button class="tab-btn online"        onclick="filterTab('online',this)">📱 Online</button>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Resi</th>
            <th>Customer</th>
            <th>Pembayaran</th>
            <th>Harga</th>
            <th>Komisi</th>
            <th>Bersih</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          @forelse($completed as $order)
          @php
            $isCash     = in_array(strtolower($order->payment_method ?? 'cash'), $cashMethods);
            $methodLabel = $isCash ? 'Tunai' : ucfirst($order->payment_method ?? 'Online');
            $methodIcon  = $isCash ? '💵' : match(strtolower($order->payment_method ?? '')) {
              'transfer'       => '💳',
              'qris'           => '📱',
              'ewallet','wallet'=> '👛',
              default          => '📱',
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
            <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>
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

  {{-- KOMISI & TARIK SALDO --}}
  <div class="komisi-card fade-in">
    <div class="komisi-header">📋 Rincian & Tarik Saldo</div>
    <div class="komisi-body">

      {{-- Saldo tarik --}}
      <div class="saldo-box">
        <div class="saldo-box-label">💳 Saldo Bisa Ditarik</div>
        <div class="saldo-box-value">Rp {{ number_format($saldoBisTarik) }}</div>
        <div class="saldo-box-note">
          Dari {{ $ordersOnline->count() }} transaksi online (transfer, QRIS, e-wallet)
        </div>
      </div>

      {{-- Cash info --}}
      <div class="cash-info-box">
        <p>
          💵 <strong>Rp {{ number_format($nettoCash) }}</strong> dari {{ $ordersCash->count() }} transaksi tunai
          sudah kamu terima langsung dari customer — tidak masuk ke saldo sistem.
        </p>
      </div>

      <div class="divider"></div>

      <div class="komisi-row">
        <span class="komisi-key">Bruto Online</span>
        <span class="komisi-val blue">Rp {{ number_format($brutoOnline) }}</span>
      </div>
      <div class="komisi-row">
        <span class="komisi-key">Komisi Online ({{ $komisiPct }}%)</span>
        <span class="komisi-val red">- Rp {{ number_format($komisiOnline) }}</span>
      </div>
      <div class="komisi-row">
        <span class="komisi-key" style="font-weight:800;color:var(--text-main)">Saldo Bersih Online</span>
        <span class="komisi-val blue">Rp {{ number_format($nettoOnline) }}</span>
      </div>

      <div class="divider"></div>

      <div class="komisi-row">
        <span class="komisi-key">Bruto Tunai</span>
        <span class="komisi-val amber">Rp {{ number_format($brutoCash) }}</span>
      </div>
      <div class="komisi-row">
        <span class="komisi-key">Komisi Tunai ({{ $komisiPct }}%)</span>
        <span class="komisi-val red">- Rp {{ number_format($komisiCash) }}</span>
      </div>
      <div class="komisi-row">
        <span class="komisi-key">Bersih Tunai</span>
        <span class="komisi-val amber">Rp {{ number_format($nettoCash) }}</span>
      </div>

      <div class="divider"></div>

      <div class="komisi-row">
        <span class="komisi-key" style="font-weight:800;color:var(--text-main)">Total Bersih Semua</span>
        <span class="komisi-val green">Rp {{ number_format($totalNetto) }}</span>
      </div>

      <button
        class="withdraw-btn"
        {{ $saldoBisTarik <= 0 ? 'disabled' : '' }}
        onclick="{{ $saldoBisTarik > 0 ? 'confirmWithdraw()' : 'void(0)' }}">
        {{ $saldoBisTarik > 0 ? '💸 Tarik Saldo Rp '.number_format($saldoBisTarik) : '🚫 Tidak Ada Saldo Online' }}
      </button>

    </div>
  </div>

</div>

<script>
  /* ── Tab filter tabel ── */
  function filterTab(type, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => {
      b.classList.remove('active', 'all', 'cash', 'online');
    });
    btn.classList.add('active', type);

    let count = 0;
    document.querySelectorAll('.order-row').forEach(row => {
      const show = type === 'all' || row.dataset.type === type;
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    document.getElementById('tableCountPill').textContent = count + ' transaksi';
  }

  /* ── Konfirmasi tarik saldo ── */
  function confirmWithdraw() {
    const saldo = 'Rp {{ number_format($saldoBisTarik) }}';
    if (confirm('Tarik saldo sebesar ' + saldo + '?\n\nSaldo yang ditarik hanya dari transaksi online (transfer, QRIS, e-wallet).')) {
      alert('Permintaan penarikan ' + saldo + ' sedang diproses.\nFitur ini akan segera aktif!');
    }
  }
</script>

@endsection