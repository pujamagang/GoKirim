<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>GoKirim — {{ config('app.name', 'GoKirim') }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { height: 100%; }

    .gk-page {
      min-height: 100vh;
      font-family: 'DM Sans', sans-serif;
      background: #F0FDF4;
      display: flex;
      position: relative;
      overflow: hidden;
    }

    /* ── LEFT STRIP ── */
    .gk-strip {
      width: 420px;
      flex-shrink: 0;
      background: linear-gradient(160deg, #16A34A 0%, #14532D 100%);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 52px 48px;
    }
    @media(max-width:900px){ .gk-strip { display: none; } }

    .gk-strip::before {
      content: '';
      position: absolute;
      width: 500px; height: 500px;
      border-radius: 50%;
      border: 80px solid rgba(255,255,255,0.06);
      top: -180px; right: -200px;
    }
    .gk-strip::after {
      content: '';
      position: absolute;
      width: 300px; height: 300px;
      border-radius: 50%;
      border: 50px solid rgba(255,255,255,0.05);
      bottom: -80px; left: -80px;
    }

    .strip-brand {
      position: relative; z-index: 2;
      display: flex; align-items: center; gap: 12px;
    }
    .strip-brand-icon {
      width: 48px; height: 48px;
      background: rgba(255,255,255,0.15);
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 24px;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.2);
    }
    .strip-brand-name {
      font-family: 'Syne', sans-serif;
      font-size: 26px; font-weight: 800;
      color: #fff; letter-spacing: -0.5px;
    }
    .strip-brand-name em { font-style: normal; color: #86EFAC; }

    .strip-hero { position: relative; z-index: 2; }
    .strip-eyebrow {
      font-size: 11px; font-weight: 700;
      letter-spacing: 2.5px; text-transform: uppercase;
      color: #BBF7D0; /* ✅ lebih terang dari #86EFAC */
      margin-bottom: 16px;
      display: flex; align-items: center; gap: 8px;
    }
    .strip-eyebrow::before {
      content: ''; width: 20px; height: 2px;
      background: #BBF7D0; border-radius: 2px;
    }
    .strip-title {
      font-family: 'Syne', sans-serif;
      font-size: 42px; font-weight: 800;
      color: #fff; line-height: 1.1;
      letter-spacing: -1.2px; margin-bottom: 18px;
    }
    .strip-title em { font-style: normal; color: #86EFAC; }
    .strip-desc {
      font-size: 14.5px;
      color: rgba(255,255,255,0.90); /* ✅ dari 0.55 → 0.90 */
      line-height: 1.7; max-width: 280px;
    }

    .strip-stats {
      position: relative; z-index: 2;
      display: grid; grid-template-columns: 1fr 1fr 1fr;
      gap: 1px;
      background: rgba(255,255,255,0.15);
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.15);
    }
    .strip-stat {
      background: rgba(255,255,255,0.08);
      padding: 16px 14px;
      text-align: center;
    }
    .strip-stat-num {
      font-family: 'Syne', sans-serif;
      font-size: 22px; font-weight: 800;
      color: #fff; line-height: 1;
    }
    .strip-stat-lbl {
      font-size: 10.5px;
      color: rgba(255,255,255,0.80); /* ✅ dari 0.45 → 0.80 */
      margin-top: 4px;
    }

    .strip-notif {
      position: absolute;
      bottom: 180px; right: -20px;
      background: #fff;
      border-radius: 16px;
      padding: 12px 16px;
      display: flex; align-items: center; gap: 10px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.15);
      z-index: 5;
      animation: floatY 4s ease-in-out infinite;
    }
    @keyframes floatY {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-8px); }
    }
    .strip-notif-icon {
      width: 34px; height: 34px;
      background: linear-gradient(135deg,#22C55E,#16A34A);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px; flex-shrink: 0;
    }
    .strip-notif-title { font-size: 12px; font-weight: 700; color: #111827; }
    .strip-notif-sub   { font-size: 10.5px; color: #6B7280; margin-top: 1px; } /* ✅ dari #9CA3AF */
    .strip-notif-dot {
      width: 8px; height: 8px; border-radius: 50%;
      background: #22C55E;
      box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
      margin-left: 4px; flex-shrink: 0;
      animation: blink 2s ease-in-out infinite;
    }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.25} }

    /* ── RIGHT AREA ── */
    .gk-right {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 32px;
      position: relative;
    }
    .gk-blob {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
    }
    .gk-blob-1 {
      width: 340px; height: 340px;
      background: radial-gradient(circle, rgba(34,197,94,0.12), transparent 70%);
      top: -80px; right: -60px;
    }
    .gk-blob-2 {
      width: 260px; height: 260px;
      background: radial-gradient(circle, rgba(74,222,128,0.10), transparent 70%);
      bottom: -40px; left: 40px;
    }

    /* ── FORM CARD ── */
    .gk-card {
      position: relative; z-index: 2;
      width: 100%; max-width: 420px;
      background: #fff;
      border-radius: 24px;
      padding: 44px 40px;
      box-shadow:
        0 0 0 1.5px rgba(34,197,94,0.10),
        0 20px 60px rgba(22,163,74,0.10),
        0 4px 16px rgba(0,0,0,0.06);
      animation: cardIn .5s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes cardIn {
      from { opacity:0; transform: translateY(24px) scale(.98); }
      to   { opacity:1; transform: translateY(0) scale(1); }
    }
    .gk-card::before {
      content: '';
      position: absolute;
      top: 0; left: 40px; right: 40px;
      height: 3px;
      background: linear-gradient(90deg, #22C55E, #4ADE80, #86EFAC);
      border-radius: 0 0 4px 4px;
    }

    /* ── CARD HEADER ── */
    .gk-card-header {
      text-align: center;
      margin-bottom: 32px;
    }
    .gk-mobile-brand {
      display: none;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
    }
    @media(max-width:900px){ .gk-mobile-brand { display: flex; } }
    .gk-mobile-icon {
      width: 58px; height: 58px;
      background: linear-gradient(135deg, #22C55E, #15803D);
      border-radius: 16px;
      display: flex; align-items: center; justify-content: center;
      font-size: 26px;
      box-shadow: 0 6px 24px rgba(34,197,94,0.35);
      margin-bottom: 10px;
      animation: iconPop .6s cubic-bezier(.34,1.56,.64,1) .1s both;
    }
    @keyframes iconPop {
      from { transform: scale(.4); opacity:0; }
      to   { transform: scale(1);  opacity:1; }
    }
    .gk-mobile-name {
      font-family: 'Syne', sans-serif;
      font-size: 24px; font-weight: 800;
      color: #111827; letter-spacing: -0.5px;
    }
    .gk-mobile-name em { font-style:normal; color: #16A34A; }

    .gk-greeting-sub {
      font-size: 11.5px; font-weight: 700;
      letter-spacing: 2px; text-transform: uppercase;
      color: #16A34A; margin-bottom: 7px;
    }
    .gk-greeting-title {
      font-family: 'Syne', sans-serif;
      font-size: 26px; font-weight: 800;
      color: #111827; letter-spacing: -0.6px;
      line-height: 1.15; margin-bottom: 6px;
    }
    .gk-greeting-desc {
      font-size: 13.5px;
      color: #4B5563; /* ✅ dari #9CA3AF → gelap & terbaca */
    }

    /* ── SESSION STATUS ── */
    .gk-alert {
      background: #F0FDF4;
      border: 1.5px solid #BBF7D0;
      color: #16A34A;
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 13px; font-weight: 500;
      margin-bottom: 20px; text-align: center;
    }

    /* ── FIELDS ── */
    .gk-field { margin-bottom: 18px; }
    .gk-label {
      display: block;
      font-size: 12.5px; font-weight: 600;
      color: #374151; letter-spacing: 0.3px;
      margin-bottom: 7px;
    }
    .gk-input-wrap { position: relative; }
    .gk-input-icon {
      position: absolute; left: 14px; top: 50%;
      transform: translateY(-50%);
      font-size: 16px; pointer-events: none; opacity: .5;
    }
    .gk-input {
      width: 100%;
      background: #F9FAFB;
      border: 1.5px solid #E5E7EB;
      border-radius: 12px;
      padding: 13px 16px 13px 44px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14.5px; color: #111827;
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .gk-input::placeholder { color: #9CA3AF; }
    .gk-input:focus {
      background: #fff;
      border-color: #22C55E;
      box-shadow: 0 0 0 3.5px rgba(34,197,94,0.13);
    }
    .gk-pwd-toggle {
      position: absolute; right: 14px; top: 50%;
      transform: translateY(-50%);
      background: none; border: none;
      cursor: pointer; font-size: 16px;
      opacity: .5; transition: opacity .2s; padding: 0; line-height: 1;
    }
    .gk-pwd-toggle:hover { opacity: .85; }
    .gk-error {
      font-size: 12px; color: #EF4444;
      margin-top: 5px;
      display: flex; align-items: center; gap: 4px;
    }

    /* ── OPTIONS ── */
    .gk-options {
      display: flex; align-items: center;
      justify-content: space-between;
      margin: 4px 0 24px;
    }
    .gk-remember {
      display: flex; align-items: center; gap: 8px; cursor: pointer;
    }
    .gk-remember input[type="checkbox"] {
      width: 16px; height: 16px;
      accent-color: #22C55E; cursor: pointer;
    }
    .gk-remember span {
      font-size: 13px;
      color: #374151; /* ✅ dari #6B7280 → lebih gelap */
    }
    .gk-forgot {
      font-size: 13px; font-weight: 600;
      color: #16A34A; text-decoration: none;
      transition: color .2s;
    }
    .gk-forgot:hover { color: #15803D; }

    /* ── SUBMIT ── */
    .gk-btn {
      width: 100%;
      background: linear-gradient(135deg, #22C55E 0%, #15803D 100%);
      color: #fff;
      font-family: 'DM Sans', sans-serif;
      font-size: 15px; font-weight: 700;
      padding: 15px; border: none;
      border-radius: 13px; cursor: pointer;
      box-shadow: 0 6px 24px rgba(34,197,94,0.35);
      display: flex; align-items: center;
      justify-content: center; gap: 9px;
      transition: transform .2s, box-shadow .2s;
      position: relative; overflow: hidden;
    }
    .gk-btn::after {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,.18), transparent);
      opacity: 0; transition: opacity .2s;
    }
    .gk-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 32px rgba(34,197,94,.42); }
    .gk-btn:hover::after { opacity: 1; }
    .gk-btn:active { transform: translateY(0); }
    .gk-arrow { font-size: 18px; transition: transform .2s; display: inline-block; }
    .gk-btn:hover .gk-arrow { transform: translateX(5px); }

    /* ── DIVIDER ── */
    .gk-divider {
      display: flex; align-items: center; gap: 12px;
      margin: 22px 0 14px;
    }
    .gk-divider-line { flex: 1; height: 1px; background: #E5E7EB; }
    .gk-divider-text {
      font-size: 12px;
      color: #6B7280; /* ✅ dari #D1D5DB → gelap & terbaca */
      white-space: nowrap;
    }

    /* ── REGISTER / LOGIN HINT ── */
    .gk-register {
      text-align: center;
      font-size: 13.5px;
      color: #4B5563; /* ✅ dari #9CA3AF → gelap */
    }
    .gk-register a {
      color: #16A34A; font-weight: 700;
      text-decoration: none; transition: color .2s;
    }
    .gk-register a:hover { color: #15803D; }

    /* ── FOOTER ── */
    .gk-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 11.5px;
      color: #9CA3AF; /* ✅ dari #D1D5DB → terbaca */
      display: flex; align-items: center;
      justify-content: center; gap: 6px;
    }
    .gk-footer-dot {
      width: 4px; height: 4px; border-radius: 50%;
      background: #22C55E; opacity: .8;
    }

    /* stagger entrance */
    .gk-card > * {
      opacity: 0;
      animation: fadeUp .4s ease forwards;
    }
    .gk-card > *:nth-child(1){ animation-delay:.08s }
    .gk-card > *:nth-child(2){ animation-delay:.14s }
    .gk-card > *:nth-child(3){ animation-delay:.20s }
    .gk-card > *:nth-child(4){ animation-delay:.26s }
    .gk-card > *:nth-child(5){ animation-delay:.32s }
    .gk-card > *:nth-child(6){ animation-delay:.38s }
    @keyframes fadeUp {
      from { opacity:0; transform:translateY(14px); }
      to   { opacity:1; transform:translateY(0); }
    }
  </style>
</head>

<body>
<div class="gk-page">

  <!-- ══ LEFT STRIP ══ -->
  <div class="gk-strip">
    <div class="strip-brand">
      <div class="strip-brand-icon">🚚</div>
      <div class="strip-brand-name">Go<em>Kirim</em></div>
    </div>

    <div class="strip-hero">
      <div class="strip-eyebrow">Platform Pengiriman #1</div>
      <h1 class="strip-title">Kirim Cepat,<br>Sampai <em>Tepat</em></h1>
      <p class="strip-desc">
        Kelola semua pengiriman dalam satu dashboard. Pantau driver, lacak paket, dan tingkatkan kepuasan pelanggan secara real-time.
      </p>
    </div>

    <div class="strip-stats">
      <div class="strip-stat">
        <div class="strip-stat-num">10K+</div>
        <div class="strip-stat-lbl">Pengiriman/hari</div>
      </div>
      <div class="strip-stat">
        <div class="strip-stat-num">98%</div>
        <div class="strip-stat-lbl">Tepat waktu</div>
      </div>
      <div class="strip-stat">
        <div class="strip-stat-num">500+</div>
        <div class="strip-stat-lbl">Driver aktif</div>
      </div>
    </div>

    <div class="strip-notif">
      <div class="strip-notif-icon">📦</div>
      <div>
        <div class="strip-notif-title">Paket #GK-8821 dikirim</div>
        <div class="strip-notif-sub">2 menit lalu · Yogyakarta</div>
      </div>
      <div class="strip-notif-dot"></div>
    </div>
  </div>

  <!-- ══ RIGHT / FORM ══ -->
  <div class="gk-right">
    <div class="gk-blob gk-blob-1"></div>
    <div class="gk-blob gk-blob-2"></div>

    <div class="gk-card">
      <div class="gk-mobile-brand">
        <div class="gk-mobile-icon">🚚</div>
        <div class="gk-mobile-name">Go<em>Kirim</em></div>
      </div>

      <div class="gk-card-header">
        <div class="gk-greeting-sub">Selamat Datang</div>
        <div class="gk-greeting-title">Masuk ke GoKirim</div>
        <div class="gk-greeting-desc">Silakan masukkan akun Anda untuk melanjutkan</div>
      </div>

      @if (session('status'))
        <div class="gk-alert">{{ session('status') }}</div>
      @endif

      {{ $slot }}

      <div class="gk-footer">
        <div class="gk-footer-dot"></div>
        GoKirim &copy; {{ date('Y') }} · Aman &amp; Terpercaya
      </div>
    </div>
  </div>

</div>
</body>
</html>