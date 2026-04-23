@extends('layouts.customer')

@section('page_title', 'Beranda')

@section('content')

<style>
  /* ── HERO ── */
  .hero-card {
    background: linear-gradient(135deg, var(--green-600) 0%, var(--green-800) 100%);
    border-radius: var(--radius);
    padding: 36px 36px 0;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(22,163,74,0.28);
  }
  .hero-card::before {
    content: '';
    position: absolute; top: -60px; right: -60px;
    width: 220px; height: 220px; border-radius: 50%;
    background: rgba(255,255,255,0.06); pointer-events: none;
  }
  .hero-card::after {
    content: '';
    position: absolute; bottom: -40px; left: 30%;
    width: 180px; height: 180px; border-radius: 50%;
    background: rgba(255,255,255,0.04); pointer-events: none;
  }
  .hero-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.20);
    color: #fff; font-size: 12px; font-weight: 700;
    padding: 5px 14px; border-radius: 100px; margin-bottom: 16px;
  }
  .hero-title {
    font-size: 28px; font-weight: 800; color: #fff;
    letter-spacing: -0.5px; line-height: 1.25; margin-bottom: 10px;
  }
  .hero-title span { color: rgba(255,255,255,0.70); }
  .hero-sub {
    font-size: 13.5px; color: rgba(255,255,255,0.80);
    margin-bottom: 24px; max-width: 480px; line-height: 1.6;
  }
  .hero-btns { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 30px; }
  .hero-btn-primary {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff; color: var(--green-700);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px; font-weight: 800;
    padding: 11px 22px; border-radius: 10px;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    transition: transform .2s, box-shadow .2s;
  }
  .hero-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.16); }
  .hero-btn-secondary {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
    border: 1.5px solid rgba(255,255,255,0.25);
    color: #fff; font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px; font-weight: 700;
    padding: 11px 22px; border-radius: 10px; text-decoration: none;
    transition: background .2s;
  }
  .hero-btn-secondary:hover { background: rgba(255,255,255,0.22); }

  .hero-stats {
    display: flex; gap: 0;
    border-top: 1px solid rgba(255,255,255,0.12);
    margin: 0 -36px;
  }
  .hero-stat {
    flex: 1; padding: 16px 20px; text-align: center;
    border-right: 1px solid rgba(255,255,255,0.10);
  }
  .hero-stat:last-child { border-right: none; }
  .hero-stat-val { font-size: 20px; font-weight: 800; color: #fff; }
  .hero-stat-label { font-size: 11px; color: rgba(255,255,255,0.55); font-weight: 600; margin-top: 2px; }

  /* ── QUICK MENU ── */
  .quick-grid {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 14px; margin-bottom: 24px;
  }
  @media(max-width:900px){ .quick-grid{ grid-template-columns: repeat(2,1fr); } }
  @media(max-width:500px){ .quick-grid{ grid-template-columns: repeat(2,1fr); } }

  .quick-card {
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); padding: 20px 16px;
    text-align: center; text-decoration: none;
    box-shadow: var(--shadow-sm);
    transition: transform .2s, box-shadow .2s;
    position: relative; overflow: hidden;
  }
  .quick-card::after {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px; border-radius: var(--radius) var(--radius) 0 0;
  }
  .qc-green::after  { background: linear-gradient(90deg,#22C55E,#4ADE80); }
  .qc-teal::after   { background: linear-gradient(90deg,#14B8A6,#2DD4BF); }
  .qc-amber::after  { background: linear-gradient(90deg,#F59E0B,#FBBF24); }
  .qc-blue::after   { background: linear-gradient(90deg,#3B82F6,#60A5FA); }

  .quick-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
  .quick-icon {
    width: 46px; height: 46px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; margin: 0 auto 12px;
  }
  .qc-green .quick-icon { background: #DCFCE7; }
  .qc-teal  .quick-icon { background: #CCFBF1; }
  .qc-amber .quick-icon { background: #FFFBEB; }
  .qc-blue  .quick-icon { background: #EFF6FF; }

  .quick-title { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
  .quick-desc  { font-size: 11.5px; color: var(--text-muted); }

  /* ── 2-COL LAYOUT ── */
  .two-col { display: grid; grid-template-columns: 1fr 340px; gap: 20px; }
  @media(max-width:1100px){ .two-col{ grid-template-columns: 1fr; } }

  /* ── TABLE CARD ── */
  .table-card {
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden;
  }
  .table-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 20px; border-bottom: 1.5px solid var(--border);
  }
  .table-title {
    font-size: 14px; font-weight: 700; color: var(--text-main);
    display: flex; align-items: center; gap: 8px;
  }
  .table-count-pill {
    font-size: 11px; font-weight: 700;
    background: var(--green-100); color: var(--green-700);
    padding: 3px 10px; border-radius: 100px;
  }
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  thead tr th {
    padding: 10px 16px; font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.8px; text-transform: uppercase;
    color: var(--text-muted); text-align: left;
    background: var(--bg-base); border-bottom: 1.5px solid var(--border);
    white-space: nowrap;
  }
  tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: #F5FDF8; }
  tbody tr td { padding: 12px 16px; font-size: 13px; color: var(--text-main); vertical-align: middle; }

  .resi-code { font-weight: 700; font-size: 12px; color: var(--green-700); font-family: monospace; }
  .td-dest   { font-size: 12.5px; color: var(--text-muted); }
  .td-price  { font-weight: 700; color: var(--green-700); }

  .status-badge { display: inline-block; padding: 4px 11px; border-radius: 100px; font-size: 11px; font-weight: 700; }
  .s-selesai  { background: #F0FDF4; color: var(--green-700); border: 1px solid var(--green-100); }
  .s-diproses { background: #ECFDF5; color: #059669; }
  .s-pending  { background: #FFFBEB; color: #D97706; }
  .s-batal    { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }

  .btn-track {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11.5px; font-weight: 700;
    background: var(--green-100); color: var(--green-700);
    border: none; border-radius: 8px;
    padding: 5px 11px; text-decoration: none;
    transition: background .15s; cursor: pointer;
  }
  .btn-track:hover { background: var(--green-200, #BBF7D0); }

  .table-footer {
    padding: 12px 20px; border-top: 1.5px solid var(--border);
    font-size: 12px; color: var(--text-muted);
    display: flex; justify-content: space-between; align-items: center;
  }
  .link-all {
    font-size: 12.5px; font-weight: 700; color: var(--green-600);
    text-decoration: none;
  }
  .link-all:hover { text-decoration: underline; }

  /* ── INFO CARD ── */
  .info-card {
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); overflow: hidden;
    box-shadow: var(--shadow-sm); margin-bottom: 16px;
  }
  .info-card-header {
    padding: 14px 18px; border-bottom: 1.5px solid var(--border);
    font-size: 13.5px; font-weight: 700; color: var(--text-main);
    display: flex; align-items: center; gap: 7px;
  }
  .info-item {
    display: flex; align-items: center; gap: 12px;
    padding: 13px 18px; border-bottom: 1px solid var(--border);
    transition: background .15s; text-decoration: none;
  }
  .info-item:last-child { border-bottom: none; }
  .info-item:hover { background: #F5FDF8; }
  .info-icon {
    width: 36px; height: 36px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
  }
  .info-text  { font-size: 13px; font-weight: 600; color: var(--text-main); }
  .info-sub   { font-size: 11px; color: var(--text-muted); margin-top: 1px; }
  .info-arrow { margin-left: auto; color: var(--text-muted); font-size: 14px; }

  /* ── STEPS CARD ── */
  .steps-card {
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); overflow: hidden;
    box-shadow: var(--shadow-sm);
  }
  .step-item {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 14px 18px; border-bottom: 1px solid var(--border);
  }
  .step-item:last-child { border-bottom: none; }
  .step-num {
    width: 28px; height: 28px; border-radius: 50%;
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    color: #fff; font-size: 12px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; margin-top: 1px;
  }
  .step-title { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
  .step-desc  { font-size: 11.5px; color: var(--text-muted); }

  /* ══════════════════════════════════════════
     VOUCHER SECTION — BARU
  ══════════════════════════════════════════ */
  .voucher-section {
    margin-bottom: 16px;
  }
  .voucher-section-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px; border-bottom: 1.5px solid var(--border);
    font-size: 13.5px; font-weight: 700; color: var(--text-main);
  }
  .voucher-section-wrap {
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); overflow: hidden;
    box-shadow: var(--shadow-sm);
  }
  .voucher-count-pill {
    font-size: 11px; font-weight: 700;
    background: #FEF9C3; color: #A16207;
    padding: 3px 10px; border-radius: 100px;
  }

  /* tiket voucher */
  .voucher-ticket {
    display: flex; align-items: stretch;
    margin: 12px 14px;
    border-radius: 12px; overflow: hidden;
    border: 1.5px solid #E9F5FF;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    position: relative;
    background: #fff;
    transition: transform .2s, box-shadow .2s;
  }
  .voucher-ticket:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.10);
  }

  /* notch kiri & kanan (efek tiket) */
  .voucher-ticket::before,
  .voucher-ticket::after {
    content: '';
    position: absolute; top: 50%; transform: translateY(-50%);
    width: 16px; height: 16px; border-radius: 50%;
    background: var(--bg-base, #F8FAFC);
    border: 1.5px solid var(--border);
    z-index: 2;
  }
  .voucher-ticket::before { left: 80px; margin-left: -8px; }
  .voucher-ticket::after  { left: 80px; margin-left: -8px; display: none; }

  /* strip kiri berwarna */
  .vt-left {
    width: 80px; min-width: 80px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    padding: 14px 10px;
    position: relative;
  }
  .vt-left::after {
    content: '';
    position: absolute; right: 0; top: 10%; bottom: 10%;
    width: 1.5px;
    background: repeating-linear-gradient(
      to bottom,
      transparent, transparent 5px,
      rgba(255,255,255,0.35) 5px, rgba(255,255,255,0.35) 10px
    );
  }
  .vt-emoji  { font-size: 26px; margin-bottom: 4px; }
  .vt-type   { font-size: 9px; font-weight: 800; letter-spacing: 0.8px; text-transform: uppercase; color: rgba(255,255,255,0.85); }

  /* konten kanan */
  .vt-right {
    flex: 1; padding: 13px 14px 13px 18px;
    display: flex; flex-direction: column; justify-content: center;
  }
  .vt-name   { font-size: 13px; font-weight: 800; color: var(--text-main); margin-bottom: 3px; }
  .vt-disc   { font-size: 18px; font-weight: 900; color: var(--green-700); margin-bottom: 4px; line-height: 1.1; }
  .vt-meta   { font-size: 11px; color: var(--text-muted); display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
  .vt-meta span { display: inline-flex; align-items: center; gap: 3px; }

  /* tombol PAKAI */
  .btn-pakai {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12px; font-weight: 800;
    padding: 8px 16px; border-radius: 9px;
    border: none; cursor: pointer;
    transition: transform .15s, box-shadow .15s, opacity .15s;
    align-self: flex-start;
    text-decoration: none;
    letter-spacing: 0.2px;
  }
  .btn-pakai:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
  .btn-pakai:active { transform: scale(0.97); }
  .btn-pakai.used {
    background: #F1F5F9 !important; color: #94A3B8 !important;
    cursor: not-allowed; pointer-events: none;
  }

  /* warna per tipe */
  .vt-persen  .vt-left { background: linear-gradient(160deg,#16A34A,#15803D); }
  .vt-nominal .vt-left { background: linear-gradient(160deg,#2563EB,#1D4ED8); }
  .vt-gratis  .vt-left { background: linear-gradient(160deg,#D97706,#B45309); }
  .vt-spesial .vt-left { background: linear-gradient(160deg,#7C3AED,#6D28D9); }

  .vt-persen  .btn-pakai { background: linear-gradient(135deg,#22C55E,#16A34A); color:#fff; box-shadow:0 3px 10px rgba(22,163,74,0.30); }
  .vt-nominal .btn-pakai { background: linear-gradient(135deg,#3B82F6,#2563EB); color:#fff; box-shadow:0 3px 10px rgba(37,99,235,0.28); }
  .vt-gratis  .btn-pakai { background: linear-gradient(135deg,#F59E0B,#D97706); color:#fff; box-shadow:0 3px 10px rgba(217,119,6,0.28); }
  .vt-spesial .btn-pakai { background: linear-gradient(135deg,#8B5CF6,#7C3AED); color:#fff; box-shadow:0 3px 10px rgba(124,58,237,0.28); }

  /* badge kadaluarsa */
  .vt-exp-warn {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 10px; font-weight: 700; color: #DC2626;
    background: #FEF2F2; padding: 2px 8px; border-radius: 100px;
    border: 1px solid #FECACA;
  }

  /* kosong */
  .voucher-empty {
    padding: 32px 20px; text-align: center; color: var(--text-muted);
  }
  .voucher-empty-icon { font-size: 40px; margin-bottom: 10px; }
  .voucher-empty p { font-size: 12.5px; }

  /* ── MODAL KONFIRMASI VOUCHER ── */
  .modal-overlay {
    display: none; position: fixed; inset: 0; z-index: 9999;
    background: rgba(0,0,0,0.45); backdrop-filter: blur(4px);
    align-items: center; justify-content: center;
  }
  .modal-overlay.active { display: flex; }
  .modal-box {
    background: #fff; border-radius: 20px;
    width: 90%; max-width: 400px; overflow: hidden;
    box-shadow: 0 24px 60px rgba(0,0,0,0.20);
    animation: modalIn .25s cubic-bezier(.34,1.56,.64,1);
  }
  @keyframes modalIn { from { transform: scale(.88) translateY(20px); opacity:0; } to { transform: scale(1) translateY(0); opacity:1; } }
  .modal-head {
    padding: 24px 24px 16px;
    text-align: center;
  }
  .modal-emo  { font-size: 48px; margin-bottom: 12px; }
  .modal-title { font-size: 17px; font-weight: 800; color: var(--text-main); margin-bottom: 6px; }
  .modal-sub   { font-size: 13px; color: var(--text-muted); line-height: 1.6; }
  .modal-ticket {
    margin: 0 20px 20px;
    background: linear-gradient(135deg,#F0FDF4,#DCFCE7);
    border: 2px dashed #86EFAC;
    border-radius: 14px; padding: 16px 20px; text-align: center;
  }
  .modal-ticket-code {
    font-size: 22px; font-weight: 900; letter-spacing: 4px;
    color: var(--green-700); font-family: monospace;
    margin-bottom: 6px;
  }
  .modal-ticket-disc {
    font-size: 13px; font-weight: 700; color: var(--green-600);
  }
  .modal-actions {
    display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
    padding: 0 20px 24px;
  }
  .modal-btn-cancel {
    padding: 11px; border-radius: 11px; border: 1.5px solid var(--border);
    background: #fff; font-size: 13.5px; font-weight: 700; color: var(--text-muted);
    cursor: pointer; transition: background .15s;
  }
  .modal-btn-cancel:hover { background: #F8FAFC; }
  .modal-btn-confirm {
    padding: 11px; border-radius: 11px; border: none;
    background: linear-gradient(135deg,#22C55E,#16A34A);
    font-size: 13.5px; font-weight: 800; color: #fff;
    cursor: pointer; box-shadow: 0 4px 14px rgba(22,163,74,0.30);
    transition: transform .15s, box-shadow .15s;
  }
  .modal-btn-confirm:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(22,163,74,0.38); }

  /* toast notif */
  .toast {
    position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(80px);
    background: #1E293B; color: #fff; padding: 13px 22px;
    border-radius: 12px; font-size: 13.5px; font-weight: 600;
    box-shadow: 0 8px 24px rgba(0,0,0,0.20); z-index: 99999;
    display: flex; align-items: center; gap: 9px;
    transition: transform .35s cubic-bezier(.34,1.56,.64,1), opacity .35s;
    opacity: 0; pointer-events: none; white-space: nowrap;
  }
  .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }

  /* ── ANIMASI ── */
  .fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.04s }
  .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s }
  .fade-in:nth-child(4){ animation-delay:.16s }
</style>


<!-- ═══════════════ HERO ═══════════════ -->
<div class="hero-card fade-in">
  <div class="hero-tag">🚀 Platform Pengiriman Modern</div>
  <h1 class="hero-title">
    Halo, {{ auth()->user()->name ?? 'Customer' }}! 👋<br>
    <span>Mau kirim apa hari ini?</span>
  </h1>
  <p class="hero-sub">
    Kirim barang & antar orang lebih cepat, aman, dan terpercaya bersama GoKirim.
  </p>
  <div class="hero-btns">
    <a href="{{ route('kirim-barang') }}" class="hero-btn-primary">📦 Kirim Barang</a>
    <a href="{{ route('antar-orang') }}"  class="hero-btn-secondary">👥 Antar Orang</a>
    <a href="{{ route('tracking') }}"     class="hero-btn-secondary">🗺️ Tracking</a>
  </div>
  <div class="hero-stats">
    <div class="hero-stat">
      <div class="hero-stat-val">{{ $totalOrders ?? 0 }}</div>
      <div class="hero-stat-label">Total Pesanan</div>
    </div>
    <div class="hero-stat">
      <div class="hero-stat-val">{{ $selesaiOrders ?? 0 }}</div>
      <div class="hero-stat-label">Selesai</div>
    </div>
    <div class="hero-stat">
      <div class="hero-stat-val">{{ $activeOrders ?? 0 }}</div>
      <div class="hero-stat-label">Aktif</div>
    </div>
  </div>
</div>


<!-- ═══════════════ QUICK MENU ═══════════════ -->
<div class="quick-grid">
  <a href="{{ route('kirim-barang') }}" class="quick-card qc-green fade-in">
    <div class="quick-icon">📦</div>
    <div class="quick-title">Kirim Barang</div>
    <div class="quick-desc">Buat pesanan baru</div>
  </a>
  <a href="{{ route('antar-orang') }}" class="quick-card qc-teal fade-in">
    <div class="quick-icon">👥</div>
    <div class="quick-title">Antar Orang</div>
    <div class="quick-desc">Pesan layanan ojek</div>
  </a>
  <a href="{{ route('tracking') }}" class="quick-card qc-amber fade-in">
    <div class="quick-icon">🗺️</div>
    <div class="quick-title">Tracking</div>
    <div class="quick-desc">Lacak paket realtime</div>
  </a>
  <a href="{{ route('riwayat') }}" class="quick-card qc-blue fade-in">
    <div class="quick-icon">📋</div>
    <div class="quick-title">Riwayat</div>
    <div class="quick-desc">Lihat semua aktivitas</div>
  </a>
</div>


<!-- ═══════════════ 2 COL ═══════════════ -->
<div class="two-col">

  <!-- ═══ PESANAN TERBARU (kiri) ═══ -->
  <div class="table-card fade-in">
    <div class="table-card-header">
      <div class="table-title">
        📦 Pesanan Terbaru
        <span class="table-count-pill">{{ $recentOrders->count() }} pesanan</span>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Resi</th>
            <th>Tujuan</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentOrders as $order)
          <tr>
            <td><span class="resi-code">{{ $order->resi ?? '#'.str_pad($order->id,5,'0',STR_PAD_LEFT) }}</span></td>
            <td><span class="td-dest">{{ $order->destination }}</span></td>
            <td><span class="td-price">Rp {{ number_format($order->price) }}</span></td>
            <td>
              @php $st = strtolower($order->status); @endphp
              @if($st==='selesai')
                <span class="status-badge s-selesai">✅ Selesai</span>
              @elseif($st==='diproses')
                <span class="status-badge s-diproses">🔄 Diproses</span>
              @elseif($st==='pending')
                <span class="status-badge s-pending">⏳ Pending</span>
              @else
                <span class="status-badge s-batal">❌ Batal</span>
              @endif
            </td>
            <td>
              <a href="{{ route('tracking', ['resi' => $order->resi ?? $order->id]) }}"
                 class="btn-track">🗺️ Lacak</a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align:center;padding:40px 20px;color:var(--text-muted)">
              <div style="font-size:36px;margin-bottom:10px">📭</div>
              <p style="font-size:13px">Belum ada pesanan.<br>
                <a href="{{ route('kirim-barang') }}" style="color:var(--green-600);font-weight:700">
                  Buat pesanan sekarang →
                </a>
              </p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="table-footer">
      <span>Menampilkan {{ $recentOrders->count() }} pesanan terakhir</span>
      <a href="{{ route('pesanan') }}" class="link-all">Lihat semua →</a>
    </div>
  </div>


  <!-- ═══ KOLOM KANAN ═══ -->
  <div>

    <!-- ════════════════════════════════
         VOUCHER TERSEDIA ← BAGIAN BARU
    ════════════════════════════════ -->
    <div class="voucher-section fade-in">
      <div class="voucher-section-wrap">
        <div class="voucher-section-header">
          <span style="display:flex;align-items:center;gap:7px">
            🎟️ Voucher Tersedia
          </span>
          @if(isset($availableVouchers) && $availableVouchers->count())
            <span class="voucher-count-pill">{{ $availableVouchers->count() }} voucher</span>
          @endif
        </div>

        @if(isset($availableVouchers) && $availableVouchers->count())

          @foreach($availableVouchers as $voucher)
          @php
            /* ── warna & ikon berdasarkan discount_type ── */
            $vtClass = match($voucher->discount_type) {
              'persen'  => 'vt-persen',
              'nominal' => 'vt-nominal',
              'gratis'  => 'vt-gratis',
              default   => 'vt-spesial',
            };
            $vtEmoji = match($voucher->discount_type) {
              'persen'  => '🏷️',
              'nominal' => '💰',
              'gratis'  => '🎁',
              default   => '⭐',
            };
            $vtLabel = match($voucher->discount_type) {
              'persen'  => 'DISKON %',
              'nominal' => 'POTONGAN',
              'gratis'  => 'GRATIS',
              default   => 'SPESIAL',
            };

            /* ── format nilai diskon ── */
            $discText = $voucher->discount_type === 'persen'
              ? number_format($voucher->discount_value, 0) . '%'
              : 'Rp ' . number_format($voucher->discount_value, 0, ',', '.');

            /* ── sisa kuota (quota - used_count) ── */
            $sisaKuota = max(0, $voucher->quota - $voucher->used_count);

            /* ── info expired_at ── */
            $expText = null;
            $expWarn = false;
            if (!empty($voucher->expired_at)) {
              $expDate = \Carbon\Carbon::parse($voucher->expired_at)->startOfDay();
              $diff    = (int) now()->startOfDay()->diffInDays($expDate, false);
              if ($diff === 0) {
                $expText = 'Berakhir hari ini!';
                $expWarn = true;
              } elseif ($diff > 0 && $diff <= 3) {
                $expText = 'Berakhir ' . $diff . ' hari lagi';
                $expWarn = true;
              } elseif ($diff > 0) {
                $expText = 'Berlaku s/d ' . $expDate->translatedFormat('d M Y');
              } else {
                $expText = null; // sudah expired, tidak ditampilkan (sudah difilter controller)
              }
            }

            /* ── min_order (bisa null/0 = tidak ada minimum) ── */
            $minOrder = (float) $voucher->min_order;

            /* ── data untuk modal JS ── */
            $modalData = json_encode([
              'id'          => $voucher->id,
              'code'        => $voucher->code,
              'description' => $voucher->description ?? 'Voucher Diskon GoKirim',
              'disc'        => $discText,
              'type'        => $voucher->discount_type,
              'min_order'   => $minOrder,
              'sisa'        => $sisaKuota,
            ]);
          @endphp

          <div class="voucher-ticket {{ $vtClass }}" id="vt-{{ $voucher->id }}">
            <!-- strip kiri berwarna -->
            <div class="vt-left">
              <div class="vt-emoji">{{ $vtEmoji }}</div>
              <div class="vt-type">{{ $vtLabel }}</div>
            </div>

            <!-- konten kanan -->
            <div class="vt-right">
              {{-- Judul: pakai description karena tidak ada kolom name --}}
              <div class="vt-name">{{ $voucher->description ?? 'Voucher Diskon GoKirim' }}</div>

              {{-- Nilai diskon besar --}}
              <div class="vt-disc">Diskon {{ $discText }}</div>

              {{-- Meta info --}}
              <div class="vt-meta">
                @if($minOrder > 0)
                  <span>🛒 Min. Rp {{ number_format($minOrder, 0, ',', '.') }}</span>
                @else
                  <span>🛒 Tanpa min. belanja</span>
                @endif

                <span>🎯 Sisa {{ $sisaKuota }} kuota</span>

                @if($expWarn && $expText)
                  <span class="vt-exp-warn">⚠️ {{ $expText }}</span>
                @elseif($expText)
                  <span>📅 {{ $expText }}</span>
                @endif
              </div>

              {{-- Kode voucher kecil --}}
              <div style="font-size:11px;color:var(--text-muted);margin-bottom:10px;font-family:monospace;font-weight:700;letter-spacing:1px">
                KODE: <span style="color:var(--green-700)">{{ $voucher->code }}</span>
              </div>

              <!-- Tombol PAKAI -->
              <button
                class="btn-pakai"
                onclick="bukaModalVoucher({{ $modalData }})"
                data-id="{{ $voucher->id }}"
              >
                ✅ Pakai Voucher
              </button>
            </div>
          </div>

          @endforeach

        @else
          <div class="voucher-empty">
            <div class="voucher-empty-icon">🎟️</div>
            <p>Tidak ada voucher tersedia saat ini.<br>
              <span style="color:var(--green-600);font-weight:700">Pantau terus untuk promo menarik!</span>
            </p>
          </div>
        @endif

      </div>
    </div>
    <!-- /VOUCHER -->


    <!-- LAYANAN CEPAT -->
    <div class="info-card fade-in">
      <div class="info-card-header">⚡ Layanan Cepat</div>

      <a href="{{ route('kirim-barang') }}" class="info-item">
        <div class="info-icon" style="background:#DCFCE7">📦</div>
        <div>
          <div class="info-text">Kirim Barang</div>
          <div class="info-sub">Reguler & Ekspres</div>
        </div>
        <span class="info-arrow">›</span>
      </a>

      <a href="{{ route('antar-orang') }}" class="info-item">
        <div class="info-icon" style="background:#CCFBF1">👥</div>
        <div>
          <div class="info-text">Antar Orang</div>
          <div class="info-sub">Ojek & Taksi</div>
        </div>
        <span class="info-arrow">›</span>
      </a>

      <a href="{{ route('tracking') }}" class="info-item">
        <div class="info-icon" style="background:#FFFBEB">🗺️</div>
        <div>
          <div class="info-text">Lacak Pesanan</div>
          <div class="info-sub">Tracking realtime</div>
        </div>
        <span class="info-arrow">›</span>
      </a>

      <a href="{{ route('bantuan') }}" class="info-item">
        <div class="info-icon" style="background:#EFF6FF">❓</div>
        <div>
          <div class="info-text">Bantuan</div>
          <div class="info-sub">FAQ & Kontak CS</div>
        </div>
        <span class="info-arrow">›</span>
      </a>
    </div>


    <!-- CARA KERJA -->
    <div class="steps-card fade-in">
      <div class="info-card-header" style="padding:14px 18px;border-bottom:1.5px solid var(--border);font-size:13.5px;font-weight:700;display:flex;align-items:center;gap:7px">
        📖 Cara Kerja
      </div>
      @php
        $steps = [
          ['Pilih Layanan',  'Kirim barang atau antar orang'],
          ['Isi Lokasi',     'Tentukan titik jemput & tujuan'],
          ['Driver Datang',  'Driver menerima & menuju lokasi'],
          ['Selesai',        'Pesanan sampai dengan aman'],
        ];
      @endphp
      @foreach($steps as $i => $step)
      <div class="step-item">
        <div class="step-num">{{ $i + 1 }}</div>
        <div>
          <div class="step-title">{{ $step[0] }}</div>
          <div class="step-desc">{{ $step[1] }}</div>
        </div>
      </div>
      @endforeach
    </div>

  </div><!-- /right col -->

</div><!-- /two-col -->


<!-- ═══════════════════════════════════════
     MODAL KONFIRMASI PAKAI VOUCHER
═══════════════════════════════════════ -->
<div class="modal-overlay" id="voucherModal" onclick="tutupModal(event)">
  <div class="modal-box">
    <div class="modal-head">
      <div class="modal-emo" id="modal-emo">🎟️</div>
      <div class="modal-title" id="modal-title">Gunakan Voucher Ini?</div>
      <div class="modal-sub"  id="modal-sub">Voucher akan disalin & diterapkan saat checkout.</div>
    </div>
    <div class="modal-ticket">
      <div class="modal-ticket-code" id="modal-code">-</div>
      <div class="modal-ticket-disc" id="modal-disc">-</div>
    </div>
    <div class="modal-actions">
      <button class="modal-btn-cancel"  onclick="tutupModalBtn()">Batal</button>
      <button class="modal-btn-confirm" onclick="konfirmasiPakai()">✅ Pakai Sekarang</button>
    </div>
  </div>
</div>

<!-- Toast notifikasi -->
<div class="toast" id="toast"></div>


<script>
  /* ── state aktif ── */
  let activeVoucher = null;

  /* ── buka modal ── */
  function bukaModalVoucher(data) {
    activeVoucher = data;

    // ikon sesuai tipe
    document.getElementById('modal-emo').textContent =
      data.type === 'persen' ? '🏷️' : data.type === 'nominal' ? '💰' : data.type === 'gratis' ? '🎁' : '⭐';

    document.getElementById('modal-title').textContent = 'Gunakan Voucher Ini?';

    // sub-teks: description + min order + sisa kuota
    let sub = data.description || 'Voucher Diskon GoKirim';
    if (data.min_order > 0) {
      sub += '\nMin. belanja Rp ' + Number(data.min_order).toLocaleString('id-ID');
    } else {
      sub += '\nTanpa minimum belanja';
    }
    if (data.sisa !== undefined) {
      sub += '  •  Sisa ' + data.sisa + ' kuota';
    }
    document.getElementById('modal-sub').textContent = sub;

    document.getElementById('modal-code').textContent = data.code;
    document.getElementById('modal-disc').textContent = 'Diskon ' + data.disc;
    document.getElementById('voucherModal').classList.add('active');
  }

  /* ── tutup modal ── */
  function tutupModal(e) {
    if (e.target === document.getElementById('voucherModal'))
      document.getElementById('voucherModal').classList.remove('active');
  }
  function tutupModalBtn() {
    document.getElementById('voucherModal').classList.remove('active');
  }

  /* ── konfirmasi pakai ── */
  function konfirmasiPakai() {
    if (!activeVoucher) return;

    /* 1. Salin kode ke clipboard */
    navigator.clipboard.writeText(activeVoucher.code).catch(() => {});

    /* 2. Simpan ke sessionStorage agar halaman kirim-barang bisa mengambilnya */
    sessionStorage.setItem('voucher_code',  activeVoucher.code);
    sessionStorage.setItem('voucher_disc',  activeVoucher.disc);
    sessionStorage.setItem('voucher_id',    activeVoucher.id);

    /* 3. Tandai tombol sudah dipakai (opsional UX) */
    const btn = document.querySelector('[data-id="' + activeVoucher.id + '"]');
    if (btn) {
      btn.classList.add('used');
      btn.textContent = '✅ Tersalin';
    }

    /* 4. Tutup modal */
    document.getElementById('voucherModal').classList.remove('active');

    /* 5. Tampilkan toast */
    tampilkanToast('🎉 Kode ' + activeVoucher.code + ' berhasil disalin! Berlaku di checkout.');

    /* 6. Optional: redirect langsung ke halaman kirim barang */
    // window.location.href = '{{ route("kirim-barang") }}?voucher=' + activeVoucher.code;
  }

  /* ── toast helper ── */
  function tampilkanToast(pesan) {
    const t = document.getElementById('toast');
    t.textContent = pesan;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3500);
  }

  /* ── copy kode manual (klik kode di luar modal) ── */
  function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => tampilkanToast('📋 Kode ' + code + ' disalin!'));
  }
</script>

@endsection