<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>GoKirim Driver — @yield('page_title', 'Dashboard')</title>

@vite(['resources/css/app.css','resources/js/app.js'])

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-50:   #F0FDF4;
    --green-100:  #DCFCE7;
    --green-500:  #22C55E;
    --green-600:  #16A34A;
    --green-700:  #15803D;
    --green-800:  #166534;
    --green-900:  #14532D;
    --border:     #D1F0E0;
    --bg-base:    #F2FBF6;
    --text-main:  #1A2E1E;
    --text-muted: #6B8F78;
    --shadow-sm:  0 1px 4px rgba(22,163,74,0.08);
    --shadow-md:  0 4px 20px rgba(22,163,74,0.11);
    --shadow-lg:  0 8px 32px rgba(22,163,74,0.14);
    --sidebar-w:  256px;
    --topbar-h:   64px;
    --radius:     16px;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg-base);
    color: var(--text-main);
    min-height: 100vh;
  }

  /* ══ SIDEBAR ══ */
  .sidebar {
    position: fixed; top: 0; left: 0; bottom: 0;
    width: var(--sidebar-w);
    background: linear-gradient(175deg, var(--green-800) 0%, var(--green-900) 100%);
    display: flex; flex-direction: column;
    z-index: 100; overflow: hidden;
  }
  .sidebar::before {
    content: ''; position: absolute; top: -60px; right: -60px;
    width: 180px; height: 180px; border-radius: 50%;
    background: rgba(255,255,255,0.04); pointer-events: none;
  }
  .sidebar::after {
    content: ''; position: absolute; bottom: 60px; left: -50px;
    width: 150px; height: 150px; border-radius: 50%;
    background: rgba(255,255,255,0.03); pointer-events: none;
  }

  .sidebar-brand {
    padding: 24px 22px 20px; border-bottom: 1px solid rgba(255,255,255,0.08);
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

  .online-badge {
    margin: 12px 14px 0;
    display: flex; align-items: center; gap: 8px;
    padding: 10px 14px; border-radius: 10px;
    background: rgba(34,197,94,0.15);
    border: 1px solid rgba(34,197,94,0.25);
    cursor: pointer; transition: background .2s;
    flex-shrink: 0;
  }
  .online-badge:hover { background: rgba(34,197,94,0.22); }
  .online-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--green-500); flex-shrink: 0;
    animation: pulse 2s infinite;
  }
  .online-dot.offline { background: #EF4444; animation: none; }
  @keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.45); }
    50%      { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
  }
  .online-text { font-size: 12px; font-weight: 700; color: #fff; }
  .online-sub  { font-size: 10px; color: rgba(255,255,255,0.5); }

  .sidebar-nav {
    flex: 1; padding: 14px 12px;
    display: flex; flex-direction: column; gap: 2px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,0.1) transparent;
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
    padding: 9px 12px; border-radius: 10px;
    color: rgba(255,255,255,0.62); text-decoration: none;
    font-size: 13px; font-weight: 600;
    transition: background .18s, color .18s;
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
  .nav-badge.red { background: #EF4444; }

  .sidebar-user {
    margin: 0 12px 12px; padding: 12px 14px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 12px; display: flex; align-items: center; gap: 10px;
  }
  .sidebar-user-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 800; color: #fff; flex-shrink: 0;
    overflow: hidden;
  }
  .sidebar-user-avatar img {
    width: 100%; height: 100%; object-fit: cover; border-radius: 50%;
  }
  .sidebar-user-avatar .avatar-initial {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 800; color: #fff;
  }
  .sidebar-user-name { font-size: 12.5px; font-weight: 700; color: #fff; }
  .sidebar-user-role { font-size: 10.5px; color: rgba(255,255,255,0.45); }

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

  /* ══ TOPBAR ══ */
  .topbar {
    position: fixed; top: 0; left: var(--sidebar-w); right: 0;
    height: var(--topbar-h); background: #fff;
    border-bottom: 1.5px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 30px; z-index: 90; box-shadow: var(--shadow-sm);
  }
  .breadcrumb { font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 5px; }
  .breadcrumb span { color: var(--green-600); font-weight: 700; }
  .topbar-right { display: flex; align-items: center; gap: 12px; }
  .topbar-icon-btn {
    width: 36px; height: 36px; border-radius: 9px;
    background: var(--green-50); border: 1.5px solid var(--green-100);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 15px; transition: background .15s;
    position: relative; text-decoration: none;
  }
  .topbar-icon-btn:hover { background: var(--green-100); }
  .topbar-avatar {
    display: flex; align-items: center; gap: 9px;
    padding: 5px 12px 5px 5px; border-radius: 100px;
    background: var(--green-50); border: 1.5px solid var(--green-100);
    cursor: pointer; transition: background .15s; text-decoration: none;
  }
  .topbar-avatar:hover { background: var(--green-100); }
  .avatar-circle {
    width: 30px; height: 30px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #fff;
    overflow: hidden; flex-shrink: 0;
  }
  .avatar-circle img {
    width: 100%; height: 100%; object-fit: cover; border-radius: 50%;
  }
  .avatar-circle .av-initial {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #fff;
  }
  .avatar-name { font-size: 12.5px; font-weight: 700; color: var(--green-800); }
  .live-dot {
    display: flex; align-items: center; gap: 6px;
    font-size: 11.5px; color: var(--text-muted); font-weight: 500;
    background: var(--green-50); border: 1.5px solid var(--green-100);
    padding: 5px 12px; border-radius: 100px;
  }
  .live-dot::before {
    content: ''; width: 7px; height: 7px;
    background: var(--green-500); border-radius: 50%;
    animation: pulse 2s infinite;
  }

  /* ══ MAIN ══ */
  .main-content {
    margin-left: var(--sidebar-w); margin-top: var(--topbar-h);
    padding: 30px 34px;
    min-height: calc(100vh - var(--topbar-h));
  }

  /* ══ MOBILE ══ */
  .sidebar-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.4); z-index: 99;
  }
  .sidebar-overlay.active { display: block; }

  @media (max-width: 900px) {
    .sidebar { transform: translateX(-100%); transition: transform .25s ease; }
    .sidebar.open { transform: translateX(0); }
    .topbar { left: 0; }
    .main-content { margin-left: 0; padding: 20px 16px; }
    .live-dot { display: none; }
  }
</style>

</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ══ SIDEBAR ══ -->
<aside class="sidebar" id="sidebar">

  <a href="{{ route('driver.dashboard') }}" class="sidebar-brand">
    <div class="brand-icon">🚚</div>
    <div class="brand-text">
      <strong>GoKirim</strong>
      <span>Driver App</span>
    </div>
  </a>

  <div class="online-badge" id="onlineBadge" onclick="toggleStatus()">
    <div class="online-dot" id="onlineDot"></div>
    <div>
      <div class="online-text" id="onlineText">🟢 Online</div>
      <div class="online-sub">Siap menerima order</div>
    </div>
  </div>

  <nav class="sidebar-nav">

    <div class="nav-section-label">Menu Utama</div>

    <a href="{{ route('driver.dashboard') }}"
       class="nav-link {{ request()->routeIs('driver.dashboard') ? 'active' : '' }}">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <a href="{{ route('driver.orders') }}"
       class="nav-link {{ request()->routeIs('driver.orders*') ? 'active' : '' }}">
      <span class="nav-icon">📦</span> Order Masuk
      @php
        $pendingCount = \App\Models\Order::where('status','pending')
          ->whereNull('driver_id')->count();
      @endphp
      @if($pendingCount > 0)
        <span class="nav-badge red">{{ $pendingCount }}</span>
      @endif
    </a>

    <div class="nav-section-label">Aktivitas</div>

    <a href="{{ route('driver.history') }}"
       class="nav-link {{ request()->routeIs('driver.history*') ? 'active' : '' }}">
      <span class="nav-icon">📋</span> Riwayat Order
    </a>

    <div class="nav-section-label">Keuangan</div>

    <a href="{{ route('driver.penghasilan') }}"
       class="nav-link {{ request()->routeIs('driver.penghasilan*') ? 'active' : '' }}">
      <span class="nav-icon">💰</span> Penghasilan
    </a>

    <a href="{{ route('driver.rating') }}"
       class="nav-link {{ request()->routeIs('driver.rating*') ? 'active' : '' }}">
      <span class="nav-icon">⭐</span> Rating & Ulasan
    </a>

    <a href="{{ route('driver.statistik') }}"
       class="nav-link {{ request()->routeIs('driver.statistik*') ? 'active' : '' }}">
      <span class="nav-icon">📈</span> Statistik
    </a>

    <div class="nav-section-label">Operasional</div>

    <a href="{{ route('driver.navigasi') }}"
       class="nav-link {{ request()->routeIs('driver.navigasi*') ? 'active' : '' }}">
      <span class="nav-icon">🗺️</span> Navigasi
    </a>

    <a href="{{ route('driver.chat') }}"
       class="nav-link {{ request()->routeIs('driver.chat*') ? 'active' : '' }}">
      <span class="nav-icon">💬</span> Chat Customer
      @php
        try {
          $unreadChat = \App\Models\Message::whereHas('order', fn($q) =>
            $q->where('driver_id', auth()->id()))
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)->count();
        } catch (\Exception $e) { $unreadChat = 0; }
      @endphp
      @if($unreadChat > 0)
        <span class="nav-badge red">{{ $unreadChat }}</span>
      @endif
    </a>

    <a href="{{ route('driver.notifikasi') }}"
       class="nav-link {{ request()->routeIs('driver.notifikasi*') ? 'active' : '' }}">
      <span class="nav-icon">🔔</span> Notifikasi
      @php
        try {
          $driverNotifCount = \Illuminate\Support\Facades\DB::table('notifications')
            ->where('user_id', auth()->id())
            ->where('is_read', false)->count();
        } catch (\Exception $e) { $driverNotifCount = 0; }
      @endphp
      @if($driverNotifCount > 0)
        <span class="nav-badge red">{{ $driverNotifCount }}</span>
      @endif
    </a>

    <div class="nav-section-label">Akun</div>

    <a href="{{ route('driver.pengaturan') }}"
       class="nav-link {{ request()->routeIs('driver.pengaturan*') ? 'active' : '' }}">
      <span class="nav-icon">⚙️</span> Pengaturan
    </a>

  </nav>

  {{-- Sidebar user dengan foto --}}
  <div class="sidebar-user">
    <div class="sidebar-user-avatar">
      @if(auth()->user()->photo)
        <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="foto">
      @else
        <div class="avatar-initial">{{ strtoupper(substr(auth()->user()->name ?? 'D', 0, 1)) }}</div>
      @endif
    </div>
    <div>
      <div class="sidebar-user-name">{{ auth()->user()->name ?? 'Driver' }}</div>
      <div class="sidebar-user-role">🚚 Driver</div>
    </div>
  </div>

  <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="logout-btn">🚪 Logout</button>
    </form>
  </div>

</aside>


<!-- ══ TOPBAR ══ -->
<header class="topbar">
  <div style="display:flex;align-items:center;gap:12px">
    <button onclick="openSidebar()" id="hamburger"
      style="display:none;background:none;border:none;cursor:pointer;font-size:20px;color:var(--text-main)">☰</button>
    <div class="breadcrumb">
      GoKirim Driver &rsaquo; <span>@yield('page_title', 'Dashboard')</span>
    </div>
  </div>
  <div class="topbar-right">
    <div class="live-dot">{{ now()->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</div>
    <a href="{{ route('driver.pengaturan') }}" class="topbar-avatar">
      <div class="avatar-circle">
        @if(auth()->user()->photo)
          <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="foto">
        @else
          <div class="av-initial">{{ strtoupper(substr(auth()->user()->name ?? 'D', 0, 1)) }}</div>
        @endif
      </div>
      <span class="avatar-name">{{ auth()->user()->name ?? 'Driver' }}</span>
    </a>
  </div>
</header>


<!-- ══ MAIN ══ -->
<main class="main-content">
  @if(session('error'))
<div style="
  display:flex; align-items:center; gap:10px;
  background:#FEF2F2; border:1.5px solid #FECACA;
  border-radius:12px; padding:13px 18px; margin-bottom:20px;
  font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px;
  color:#DC2626; font-weight:600;
  animation:fadeUp .35s ease;
">
  <span style="font-size:18px;flex-shrink:0">🚫</span>
  {{ session('error') }}
</div>
@endif
 
@if(session('success'))
<div style="
  display:flex; align-items:center; gap:10px;
  background:#F0FDF4; border:1.5px solid #DCFCE7;
  border-radius:12px; padding:13px 18px; margin-bottom:20px;
  font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px;
  color:#15803D; font-weight:600;
  animation:fadeUp .35s ease;
">
  <span style="font-size:18px;flex-shrink:0">✅</span>
  {{ session('success') }}
</div>
@endif

  @yield('content')
</main>

@yield('scripts')

<script>
  function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('active');
  }
  function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('active');
  }
  if (window.innerWidth <= 900) document.getElementById('hamburger').style.display = 'block';
  window.addEventListener('resize', () => {
    document.getElementById('hamburger').style.display = window.innerWidth <= 900 ? 'block' : 'none';
  });

  let isOnline = true;
  function toggleStatus() {
    isOnline = !isOnline;
    const dot  = document.getElementById('onlineDot');
    const text = document.getElementById('onlineText');
    if (isOnline) {
      dot.classList.remove('offline');
      text.textContent = '🟢 Online';
    } else {
      dot.classList.add('offline');
      text.textContent = '🔴 Offline';
    }
  }
</script>

</body>
</html>