<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin GoKirim — @yield('page_title', 'Dashboard')</title>

@vite(['resources/css/app.css','resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-50:   #F0FDF4;
    --green-100:  #DCFCE7;
    --green-200:  #BBF7D0;
    --green-400:  #4ADE80;
    --green-500:  #22C55E;
    --green-600:  #16A34A;
    --green-700:  #15803D;
    --green-800:  #166534;
    --green-900:  #14532D;
    --sidebar-w:  260px;
    --topbar-h:   64px;
    --radius:     14px;
    --shadow:     0 2px 12px rgba(22,163,74,0.10);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #F2FBF6;
    color: #1A2E1E;
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* ══════════════════════════════
     SIDEBAR
  ══════════════════════════════ */
  .sidebar {
    position: fixed;
    top: 0; left: 0; bottom: 0;
    width: var(--sidebar-w);
    background: linear-gradient(175deg, var(--green-800) 0%, var(--green-900) 100%);
    display: flex;
    flex-direction: column;
    z-index: 200;
    overflow: hidden;
    transition: transform .28s cubic-bezier(.4,0,.2,1);
  }

  .sidebar::before {
    content: '';
    position: absolute; top: -60px; right: -60px;
    width: 180px; height: 180px; border-radius: 50%;
    background: rgba(255,255,255,0.04); pointer-events: none;
  }
  .sidebar::after {
    content: '';
    position: absolute; bottom: 60px; left: -50px;
    width: 150px; height: 150px; border-radius: 50%;
    background: rgba(255,255,255,0.03); pointer-events: none;
  }

  /* ── Brand ── */
  .sidebar-brand {
    padding: 24px 22px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: center; gap: 11px;
    text-decoration: none; flex-shrink: 0;
  }
  .brand-icon {
    width: 38px; height: 38px; background: var(--green-500);
    border-radius: 10px; display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0; box-shadow: 0 4px 12px rgba(34,197,94,0.35);
  }
  .brand-text strong { display: block; font-size: 15px; font-weight: 800; color: #fff; letter-spacing: -0.3px; }
  .brand-text span   { font-size: 11px; color: rgba(255,255,255,0.45); font-weight: 500; }

  /* ── Nav ── */
  .sidebar-nav {
    flex: 1; padding: 14px 12px;
    display: flex; flex-direction: column; gap: 2px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,0.1) transparent;
    -webkit-overflow-scrolling: touch;
  }
  .sidebar-nav::-webkit-scrollbar { width: 4px; }
  .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

  .nav-section-label {
    font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
    text-transform: uppercase; color: rgba(255,255,255,0.28);
    padding: 10px 10px 5px; margin-top: 4px;
  }
  .nav-link {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 10px;
    color: rgba(255,255,255,0.62); text-decoration: none;
    font-size: 13px; font-weight: 600;
    transition: background .18s, color .18s;
    -webkit-tap-highlight-color: transparent;
  }
  .nav-link:hover  { background: rgba(255,255,255,0.08); color: #fff; }
  .nav-link.active { background: var(--green-600); color: #fff; box-shadow: 0 3px 10px rgba(22,163,74,0.35); }
  .nav-link .nav-icon {
    width: 30px; height: 30px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; background: rgba(255,255,255,0.07);
    flex-shrink: 0; transition: background .18s;
  }
  .nav-link.active .nav-icon { background: rgba(255,255,255,0.18); }
  .nav-link:hover  .nav-icon { background: rgba(255,255,255,0.12); }

  .nav-badge {
    margin-left: auto; font-size: 10px; font-weight: 700;
    background: var(--green-500); color: #fff;
    padding: 2px 7px; border-radius: 100px; line-height: 1.4;
  }
  .nav-badge.red   { background: #EF4444; }
  .nav-badge.amber { background: #F59E0B; }

  /* ── Sidebar footer ── */
  .sidebar-footer { padding: 14px 12px; border-top: 1px solid rgba(255,255,255,0.08); flex-shrink: 0; }
  .logout-btn {
    width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 10px 16px; border-radius: 10px;
    background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.20);
    color: #FCA5A5; font-size: 13px; font-weight: 700;
    cursor: pointer; transition: background .18s, color .18s;
    font-family: 'Plus Jakarta Sans', sans-serif;
  }
  .logout-btn:hover { background: rgba(239,68,68,0.22); color: #FEE2E2; }

  /* ══════════════════════════════
     TOPBAR
  ══════════════════════════════ */
  .topbar {
    position: fixed; top: 0; left: var(--sidebar-w); right: 0;
    height: var(--topbar-h); background: #fff;
    border-bottom: 1.5px solid #D1F0E0;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 24px; z-index: 100;
    box-shadow: 0 1px 6px rgba(22,163,74,0.06);
    transition: left .28s cubic-bezier(.4,0,.2,1);
  }

  .topbar-left { display: flex; align-items: center; gap: 12px; }

  .hamburger-btn {
    display: none;
    width: 38px; height: 38px; border-radius: 9px;
    background: var(--green-50); border: 1.5px solid #D1F0E0;
    align-items: center; justify-content: center;
    cursor: pointer; font-size: 18px; color: #1A2E1E;
    flex-shrink: 0; transition: background .15s;
    -webkit-tap-highlight-color: transparent;
  }
  .hamburger-btn:hover { background: #DCFCE7; }

  .breadcrumb { font-size: 12px; color: #6B8F78; display: flex; align-items: center; gap: 5px; }
  .breadcrumb span { color: var(--green-600); font-weight: 700; }

  .topbar-right { display: flex; align-items: center; gap: 10px; }

  .topbar-icon-btn {
    width: 36px; height: 36px; border-radius: 9px;
    background: var(--green-50); border: 1.5px solid #D1F0E0;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 15px; transition: background .15s;
    position: relative; text-decoration: none;
    -webkit-tap-highlight-color: transparent;
  }
  .topbar-icon-btn:hover { background: #DCFCE7; }
  .notif-dot {
    position: absolute; top: 6px; right: 6px;
    width: 7px; height: 7px; background: #EF4444;
    border-radius: 50%; border: 1.5px solid #fff;
  }

  .topbar-avatar {
    display: flex; align-items: center; gap: 9px;
    padding: 5px 12px 5px 5px; border-radius: 100px;
    background: var(--green-50); border: 1.5px solid #D1F0E0;
    cursor: pointer; transition: background .15s;
    -webkit-tap-highlight-color: transparent;
  }
  .topbar-avatar:hover { background: #DCFCE7; }
  .avatar-circle {
    width: 30px; height: 30px; border-radius: 50%;
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #fff; flex-shrink: 0;
  }
  .avatar-name { font-size: 12.5px; font-weight: 700; color: var(--green-800); }

  .live-dot {
    display: flex; align-items: center; gap: 6px;
    font-size: 11.5px; color: #6B8F78; font-weight: 500;
    background: var(--green-50); border: 1.5px solid #D1F0E0;
    padding: 5px 12px; border-radius: 100px; white-space: nowrap;
  }
  .live-dot::before {
    content: ''; width: 7px; height: 7px;
    background: var(--green-500); border-radius: 50%;
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.45); }
    50%      { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
  }

  /* ══════════════════════════════
     MAIN CONTENT
  ══════════════════════════════ */
  .main-content {
    margin-left: var(--sidebar-w); margin-top: var(--topbar-h);
    padding: 28px 32px;
    min-height: calc(100vh - var(--topbar-h));
    transition: margin-left .28s cubic-bezier(.4,0,.2,1);
  }

  /* ══════════════════════════════
     OVERLAY
  ══════════════════════════════ */
  .sidebar-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.45); z-index: 199;
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
  }
  .sidebar-overlay.active { display: block; }

  /* ══════════════════════════════
     RESPONSIVE — Tablet (≤1024px)
  ══════════════════════════════ */
  @media (max-width: 1024px) {
    .main-content { padding: 22px 20px; }
    .live-dot { display: none; }
  }

  /* ══════════════════════════════
     RESPONSIVE — Mobile (≤768px)
  ══════════════════════════════ */
  @media (max-width: 768px) {
    :root { --topbar-h: 56px; }

    .sidebar {
      transform: translateX(-100%);
      width: min(var(--sidebar-w), 85vw);
      box-shadow: none;
    }
    .sidebar.open {
      transform: translateX(0);
      box-shadow: 8px 0 32px rgba(0,0,0,0.25);
    }

    .topbar {
      left: 0;
      padding: 0 16px;
    }

    .hamburger-btn { display: flex; }

    .main-content {
      margin-left: 0;
      padding: 16px 14px;
    }

    .live-dot { display: none; }

    /* Sembunyikan nama di avatar topbar, tampilkan icon saja */
    .avatar-name { display: none; }
    .topbar-avatar { padding: 4px; }
  }

  /* ══════════════════════════════
     RESPONSIVE — Small Mobile (≤480px)
  ══════════════════════════════ */
  @media (max-width: 480px) {
    .breadcrumb { font-size: 11px; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .topbar { padding: 0 12px; }
    .main-content { padding: 14px 12px; }
    .topbar-right { gap: 6px; }
  }
</style>

</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ════════════════════════════
     SIDEBAR
════════════════════════════ -->
<aside class="sidebar" id="sidebar">

  <a href="/admin/dashboard" class="sidebar-brand">
    <div class="brand-icon">🚚</div>
    <div class="brand-text">
      <strong>GoKirim</strong>
      <span>Admin Panel</span>
    </div>
  </a>

  <nav class="sidebar-nav">

    <div class="nav-section-label">Menu Utama</div>

    <a href="{{ route('admin.dashboard') }}"
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <a href="{{ route('admin.orders') }}"
       class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
      <span class="nav-icon">📦</span> Manajemen Order
    </a>

    <a href="{{ route('admin.drivers') }}"
       class="nav-link {{ request()->routeIs('admin.drivers*') ? 'active' : '' }}">
      <span class="nav-icon">🚚</span> Manajemen Driver
    </a>

    <a href="{{ route('admin.customers') }}"
       class="nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
      <span class="nav-icon">👤</span> Manajemen Customer
    </a>

    <div class="nav-section-label">Transaksi</div>

    <a href="{{ route('admin.history') }}"
       class="nav-link {{ request()->routeIs('admin.history*') ? 'active' : '' }}">
      <span class="nav-icon">📋</span> Histori Pemesanan
    </a>

    <a href="{{ route('admin.payments') }}"
       class="nav-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
      <span class="nav-icon">💰</span> Manajemen Pembayaran
    </a>

    <a href="{{ route('admin.withdrawals') }}"
       class="nav-link {{ request()->routeIs('admin.withdrawals*') ? 'active' : '' }}">
      <span class="nav-icon">💸</span> Penarikan Saldo
      @php $pendingWithdrawals = \App\Models\Withdrawal::where('status','pending')->count(); @endphp
      @if($pendingWithdrawals > 0)
        <span class="nav-badge amber">{{ $pendingWithdrawals }}</span>
      @endif
    </a>

    <div class="nav-section-label">Kualitas & Promo</div>

    <a href="{{ route('admin.reviews') }}"
       class="nav-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
      <span class="nav-icon">⭐</span> Ulasan & Rating
    </a>

    <a href="{{ route('admin.vouchers') }}"
       class="nav-link {{ request()->routeIs('admin.vouchers*') ? 'active' : '' }}">
      <span class="nav-icon">🎁</span> Promo & Voucher
    </a>

    <div class="nav-section-label">Sistem</div>

    <a href="{{ route('admin.notifications') }}"
       class="nav-link {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}">
      <span class="nav-icon">🔔</span> Notifikasi & Alert
      @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
        <span class="nav-badge red">{{ $unreadNotifCount }}</span>
      @endif
    </a>

  </nav>

  <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="logout-btn">🚪 Logout</button>
    </form>
  </div>

</aside>


<!-- ════════════════════════════
     TOPBAR
════════════════════════════ -->
<header class="topbar">

  <div class="topbar-left">
    <button class="hamburger-btn" onclick="openSidebar()" aria-label="Buka menu">☰</button>
    <div class="breadcrumb">
      GoKirim &rsaquo; <span>@yield('page_title', 'Dashboard')</span>
    </div>
  </div>

  <div class="topbar-right">
    <div class="live-dot">
      Live · {{ now()->locale('id')->isoFormat('D MMM YYYY') }}
    </div>

    <a href="{{ route('admin.notifications') }}" class="topbar-icon-btn" title="Notifikasi">
      🔔
      @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
        <span class="notif-dot"></span>
      @endif
    </a>

    <div class="topbar-avatar">
      <div class="avatar-circle">
        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
      </div>
      <span class="avatar-name">{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>
  </div>

</header>


<!-- ════════════════════════════
     MAIN
════════════════════════════ -->
<main class="main-content">
  @yield('content')
</main>

@yield('scripts')

<script>
  function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('active');
    document.body.style.overflow = '';
  }
  // Tutup sidebar saat klik nav link (mobile)
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth <= 768) closeSidebar();
    });
  });
  // Tutup sidebar saat resize ke desktop
  window.addEventListener('resize', () => {
    if (window.innerWidth > 768) closeSidebar();
  });
  // Swipe kiri untuk tutup sidebar (mobile)
  let touchStartX = 0;
  document.getElementById('sidebar').addEventListener('touchstart', e => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });
  document.getElementById('sidebar').addEventListener('touchend', e => {
    const diff = touchStartX - e.changedTouches[0].screenX;
    if (diff > 60) closeSidebar();
  }, { passive: true });
</script>

</body>
</html>