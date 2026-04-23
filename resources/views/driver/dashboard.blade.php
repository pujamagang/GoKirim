@extends('layouts.driver')

@section('page_title', 'Dashboard')

@section('content')

{{-- Leaflet CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@600&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --green-50:  #F0FDF4;
  --green-100: #DCFCE7;
  --green-500: #22C55E;
  --green-600: #16A34A;
  --green-700: #15803D;
  --blue-50:   #EFF6FF;
  --blue-500:  #3B82F6;
  --blue-600:  #2563EB;
  --amber-50:  #FFFBEB;
  --amber-500: #F59E0B;
  --teal-50:   #F0FDFA;
  --teal-500:  #14B8A6;
  --red-50:    #FEF2F2;
  --red-500:   #EF4444;
  --red-600:   #DC2626;
  --text-main:  #0F172A;
  --text-sub:   #475569;
  --text-muted: #94A3B8;
  --border:     #E2E8F0;
  --bg-base:    #F8FAFC;
  --radius:     14px;
  --radius-sm:  8px;
  --shadow-sm:  0 1px 3px rgba(0,0,0,.07), 0 1px 2px rgba(0,0,0,.04);
  --shadow-lg:  0 10px 32px rgba(0,0,0,.12);
}

.page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
.page-header h1 { font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; letter-spacing:-0.5px; color:var(--text-main); }
.page-header p  { font-size:13px; color:var(--text-muted); margin-top:4px; }
.header-badge { display:flex; align-items:center; gap:6px; background:var(--green-50); border:1.5px solid var(--green-100); color:var(--green-700); font-size:12px; font-weight:700; padding:7px 14px; border-radius:100px; }
.pulse-dot { width:8px; height:8px; border-radius:50%; background:var(--green-500); animation:pulse 1.8s infinite; }
@keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.6);} 50%{box-shadow:0 0 0 6px rgba(34,197,94,0);} }

/* ── STATS ── */
.stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px; }
@media(max-width:900px){ .stats-grid{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:480px){ .stats-grid{ grid-template-columns:1fr 1fr; gap:10px; } }

.stat-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); padding:20px 18px; position:relative; overflow:hidden; box-shadow:var(--shadow-sm); transition:transform .2s,box-shadow .2s; }
.stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-lg); }
.stat-card::after { content:''; position:absolute; top:0; left:0; right:0; height:4px; border-radius:var(--radius) var(--radius) 0 0; }
.sc-blue::after  { background:linear-gradient(90deg,#3B82F6,#60A5FA); }
.sc-amber::after { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
.sc-green::after { background:linear-gradient(90deg,#22C55E,#4ADE80); }
.sc-teal::after  { background:linear-gradient(90deg,#14B8A6,#2DD4BF); }

.stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; margin-bottom:12px; }
.sc-blue  .stat-icon { background:var(--blue-50); }
.sc-amber .stat-icon { background:var(--amber-50); }
.sc-green .stat-icon { background:var(--green-50); }
.sc-teal  .stat-icon { background:var(--teal-50); }

.stat-label { font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:5px; }
.stat-value { font-size:28px; font-weight:800; color:var(--text-main); margin-bottom:6px; }
.stat-sub   { font-size:12px; color:var(--text-muted); }
.stat-sub .up { color:var(--green-600); font-weight:700; }

/* ── LAYOUT ── */
.two-col { display:grid; grid-template-columns:1fr 380px; gap:20px; align-items:start; }
@media(max-width:1100px){ .two-col{ grid-template-columns:1fr; } }

/* ── MAP ── */
.map-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; }
.map-card-header { display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-bottom:1.5px solid var(--border); background:var(--bg-base); }
.map-title { font-size:13.5px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; }

.gps-badge { display:flex; align-items:center; gap:6px; font-size:11.5px; font-weight:700; padding:4px 12px; border-radius:100px; transition:all .3s; }
.gps-badge.detecting { background:#F1F5F9; color:var(--text-muted); }
.gps-badge.active    { background:var(--green-50); color:var(--green-700); border:1.5px solid var(--green-100); }
.gps-badge.fallback  { background:var(--amber-50); color:#92400E; border:1.5px solid #FDE68A; }
.gps-badge.error     { background:var(--red-50); color:var(--red-600); border:1.5px solid #FECACA; }

#map { width:100%; height:400px; z-index:1; }

.leaflet-popup-content-wrapper { border-radius:12px !important; box-shadow:var(--shadow-lg) !important; font-family:'Plus Jakarta Sans',sans-serif !important; border:1.5px solid var(--green-100) !important; }
.leaflet-popup-tip { background:#fff !important; }
.popup-inner .popup-title { font-weight:800; font-size:13px; color:var(--text-main); margin-bottom:6px; }
.popup-inner .popup-row   { display:flex; align-items:center; gap:6px; font-size:11.5px; color:var(--text-sub); margin-bottom:3px; font-family:'JetBrains Mono',monospace; }

.map-footer { padding:10px 20px; border-top:1px solid var(--border); font-size:12px; color:var(--text-muted); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px; }
.map-coords { font-family:'JetBrains Mono',monospace; font-size:11px; color:var(--blue-600); font-weight:600; }

.accuracy-wrap { padding:8px 20px; border-top:1px solid var(--border); background:var(--bg-base); display:flex; align-items:center; gap:10px; }
.accuracy-label { font-size:11px; color:var(--text-muted); font-weight:600; white-space:nowrap; }
.accuracy-bar-bg { flex:1; height:5px; background:var(--border); border-radius:100px; overflow:hidden; }
.accuracy-bar-fill { height:100%; border-radius:100px; background:linear-gradient(90deg,var(--green-500),#4ADE80); transition:width .5s ease; }
.accuracy-meter { font-size:11px; font-weight:700; color:var(--green-600); white-space:nowrap; }

/* ── ORDER CARD ── */
.order-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; }
.order-card-header { display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-bottom:1.5px solid var(--border); background:var(--bg-base); }
.order-card-title  { font-size:13.5px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; }
.pill     { font-size:11px; font-weight:700; background:var(--green-100); color:var(--green-700); padding:3px 10px; border-radius:100px; }
.pill.red { background:#FEF2F2; color:#DC2626; }

/* Refresh countdown */
.refresh-timer { font-size:11px; color:var(--text-muted); font-weight:600; display:flex; align-items:center; gap:5px; }
.refresh-bar-bg { width:60px; height:3px; background:var(--border); border-radius:100px; overflow:hidden; }
.refresh-bar-fill { height:100%; border-radius:100px; background:var(--green-500); transition:width 1s linear; }

.order-item { padding:16px 20px; border-bottom:1px solid var(--border); transition:background .15s; }
.order-item:last-child { border-bottom:none; }
.order-item:hover { background:#F5FDF8; }

.order-top { display:flex; align-items:flex-start; justify-content:space-between; gap:10px; margin-bottom:10px; }
.order-resi     { font-weight:800; font-size:13px; color:var(--green-700); font-family:'JetBrains Mono',monospace; }
.order-customer { font-size:12.5px; color:var(--text-muted); margin-top:3px; }

.badges-row { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }

.service-badge { font-size:11px; font-weight:700; background:var(--blue-50); color:var(--blue-600); padding:3px 10px; border-radius:100px; white-space:nowrap; }

.vehicle-badge { display:inline-flex; align-items:center; gap:4px; font-size:11px; font-weight:700; padding:3px 10px; border-radius:100px; white-space:nowrap; }
.vb-motor   { background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; }
.vb-mobil   { background:#EFF6FF; color:#1D4ED8; border:1px solid #BFDBFE; }
.vb-pickup  { background:#F0FDFA; color:#0F766E; border:1px solid #99F6E4; }
.vb-truk    { background:#FAF5FF; color:#6D28D9; border:1px solid #DDD6FE; }
.vb-default { background:#F1F5F9; color:#475569; border:1px solid #E2E8F0; }

.vehicle-match { display:flex; align-items:center; gap:7px; background:#F0FDF4; border:1.5px solid var(--green-100); border-radius:8px; padding:7px 12px; margin-bottom:10px; font-size:11.5px; color:var(--green-700); font-weight:600; }

.order-route { display:flex; flex-direction:column; gap:6px; margin-bottom:12px; }
.route-item  { display:flex; align-items:flex-start; gap:8px; font-size:12.5px; color:var(--text-main); }
.route-dot   { width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-top:4px; }
.route-dot.pickup { background:var(--blue-500); }
.route-dot.dest   { background:var(--red-500); }
.route-connector  { width:1.5px; height:12px; background:var(--border); margin-left:3px; }

.order-bottom { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; }
.order-price  { font-weight:800; font-size:15px; color:var(--green-700); }

.btn-accept { display:inline-flex; align-items:center; gap:5px; background:linear-gradient(135deg,#22C55E,#16A34A); color:#fff; border:none; border-radius:var(--radius-sm); padding:7px 14px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; box-shadow:0 3px 8px rgba(22,163,74,.28); transition:transform .15s,box-shadow .15s; }
.btn-accept:hover { transform:translateY(-1px); box-shadow:0 5px 14px rgba(22,163,74,.36); }

.btn-reject { display:inline-flex; align-items:center; gap:5px; background:var(--red-50); color:var(--red-600); border:1.5px solid #FECACA; border-radius:var(--radius-sm); padding:6px 12px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; transition:background .15s; }
.btn-reject:hover { background:#FEE2E2; }

.empty-state { text-align:center; padding:40px 20px; color:var(--text-muted); }
.empty-state .icon { font-size:40px; margin-bottom:12px; }

.fade-in { opacity:0; transform:translateY(14px); animation:fadeUp .45s ease forwards; }
@keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
.fade-in:nth-child(1){ animation-delay:.04s }
.fade-in:nth-child(2){ animation-delay:.09s }
.fade-in:nth-child(3){ animation-delay:.14s }
.fade-in:nth-child(4){ animation-delay:.19s }
</style>


{{-- PAGE HEADER --}}
<div class="page-header fade-in">
  <div>
    <h1>📊 Dashboard Driver</h1>
    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Siap antar hari ini?</p>
  </div>
  <div class="header-badge">
    <div class="pulse-dot"></div>
    Online
  </div>
</div>


{{-- STATS --}}
<div class="stats-grid">
  <div class="stat-card sc-blue fade-in">
    <div class="stat-icon">📦</div>
    <div class="stat-label">Order Masuk</div>
    <div class="stat-value">{{ $orders->where('status','pending')->count() }}</div>
    <div class="stat-sub">Menunggu diterima</div>
  </div>
  <div class="stat-card sc-amber fade-in">
    <div class="stat-icon">🔄</div>
    <div class="stat-label">Diproses</div>
    <div class="stat-value">{{ $orders->where('status','diproses')->count() }}</div>
    <div class="stat-sub">Sedang berjalan</div>
  </div>
  <div class="stat-card sc-green fade-in">
    <div class="stat-icon">✅</div>
    <div class="stat-label">Selesai Hari Ini</div>
    <div class="stat-value">{{ $orders->where('status','selesai')->count() }}</div>
    <div class="stat-sub"><span class="up">↑ Bagus!</span></div>
  </div>
  <div class="stat-card sc-teal fade-in">
    <div class="stat-icon">💰</div>
    <div class="stat-label">Pendapatan</div>
    <div class="stat-value" style="font-size:20px">
      Rp {{ number_format($orders->where('status','selesai')->sum('price')) }}
    </div>
    <div class="stat-sub">Total hari ini</div>
  </div>
</div>


{{-- 2 COL --}}
<div class="two-col">

  {{-- MAP --}}
  <div class="map-card fade-in">
    <div class="map-card-header">
      <div class="map-title">📍 Lokasi Saya (Realtime)</div>
      <div class="gps-badge detecting" id="gpsBadge">
        <span id="gpsDot">🔄</span>
        <span id="gpsText">Mendeteksi...</span>
      </div>
    </div>

    <div id="map"></div>

    <div class="accuracy-wrap" id="accuracyWrap" style="display:none">
      <span class="accuracy-label">🎯 Akurasi</span>
      <div class="accuracy-bar-bg">
        <div class="accuracy-bar-fill" id="accuracyFill" style="width:0%"></div>
      </div>
      <span class="accuracy-meter" id="accuracyMeter">—</span>
    </div>

    <div class="map-footer">
      <span id="gpsStatusText">🛰️ Mendeteksi lokasi...</span>
      <span class="map-coords" id="coordDisplay">—</span>
    </div>
  </div>


  {{-- ORDER MASUK --}}
  <div class="order-card fade-in">
    <div class="order-card-header">
      <div class="order-card-title">
        📦 Order Masuk
        @php $pendingOrders = $orders->where('status','pending'); @endphp
        <span class="pill {{ $pendingOrders->count() > 0 ? 'red' : '' }}" id="orderCountPill">
          {{ $pendingOrders->count() }} order
        </span>
      </div>
      {{-- Countdown refresh --}}
      <div class="refresh-timer">
        <span id="countdownText">2:00</span>
        <div class="refresh-bar-bg">
          <div class="refresh-bar-fill" id="refreshBar" style="width:100%"></div>
        </div>
      </div>
    </div>

    @php
      $myVehicle = strtolower(auth()->user()->vehicle_type ?? '');
    @endphp

    @forelse($pendingOrders as $order)
    @php
      $reqVehicle = strtolower($order->vehicle_type ?? '');

      $vehicleLabel = match($reqVehicle) {
        'motor', 'motorcycle' => ['icon' => '🏍️', 'label' => 'Motor',  'class' => 'vb-motor'],
        'mobil', 'car'        => ['icon' => '🚗',  'label' => 'Mobil',  'class' => 'vb-mobil'],
        'pickup'              => ['icon' => '🛻',  'label' => 'Pickup', 'class' => 'vb-pickup'],
        'truk', 'truck'       => ['icon' => '🚛',  'label' => 'Truk',   'class' => 'vb-truk'],
        default               => ['icon' => '🚚',  'label' => (ucfirst($reqVehicle) ?: 'Semua'), 'class' => 'vb-default'],
      };

      $isMatch = empty($reqVehicle) || ($myVehicle === $reqVehicle);
    @endphp

    <div class="order-item">

      <div class="order-top">
        <div>
          <div class="order-resi">{{ $order->resi ?? '#'.str_pad($order->id,5,'0',STR_PAD_LEFT) }}</div>
          <div class="order-customer">👤 {{ $order->user->name ?? 'Customer' }}</div>
        </div>
        <div class="badges-row">
          <span class="vehicle-badge {{ $vehicleLabel['class'] }}">
            {{ $vehicleLabel['icon'] }} {{ $vehicleLabel['label'] }}
          </span>
          <span class="service-badge">
            {{ $order->service_type === 'kirim_barang' ? '📦 Kirim' : '👥 Antar' }}
          </span>
        </div>
      </div>

      @if($isMatch && !empty($reqVehicle))
        <div class="vehicle-match">
          <span>✅</span> Kendaraanmu cocok untuk order ini!
        </div>
      @endif

      <div class="order-route">
        <div class="route-item">
          <div class="route-dot pickup"></div>
          <span>{{ $order->pickup_location }}</span>
        </div>
        <div class="route-connector"></div>
        <div class="route-item">
          <div class="route-dot dest"></div>
          <span>{{ $order->destination }}</span>
        </div>
      </div>

      <div class="order-bottom">
        <span class="order-price">Rp {{ number_format($order->price) }}</span>
        <div style="display:flex;gap:6px">
          <form method="POST" action="{{ route('driver.accept', $order->id) }}">
            @csrf
            <button type="submit" class="btn-accept">✅ Terima</button>
          </form>
          <form method="POST" action="{{ route('driver.reject', $order->id) }}">
            @csrf
            <button type="submit" class="btn-reject">❌ Tolak</button>
          </form>
        </div>
      </div>

    </div>
    @empty
    <div class="empty-state">
      <div class="icon">📭</div>
      <p style="font-size:13px;font-weight:700;color:var(--text-main)">Tidak ada order baru</p>
      <p style="font-size:12px;margin-top:4px">Order baru akan muncul di sini</p>
    </div>
    @endforelse
  </div>

</div>


@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

/* ════════════════════════════════════════════════
   COUNTDOWN REFRESH — 2 menit (120 detik)
════════════════════════════════════════════════ */
const REFRESH_SECONDS = 120;
let countdown = REFRESH_SECONDS;

setInterval(() => {
  countdown--;
  if (countdown <= 0) {
    location.reload();
    return;
  }
  const m = Math.floor(countdown / 60);
  const s = countdown % 60;
  document.getElementById('countdownText').textContent =
    m + ':' + String(s).padStart(2, '0');
  document.getElementById('refreshBar').style.width =
    (countdown / REFRESH_SECONDS * 100) + '%';
}, 1000);


/* ════════════════════════════════════════════════
   LEAFLET MAP
════════════════════════════════════════════════ */
/* ── Default: Yogyakarta ── */
const DEFAULT_LAT  = -7.7956;
const DEFAULT_LNG  = 110.3695;
const DEFAULT_ZOOM = 14;

const map = L.map('map', {
  zoomControl: true,
  attributionControl: true,
}).setView([DEFAULT_LAT, DEFAULT_LNG], DEFAULT_ZOOM);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© <a href="https://openstreetmap.org">OpenStreetMap</a>',
  maxZoom: 19,
}).addTo(map);

const driverIcon = L.divIcon({
  html: `
    <div style="position:relative;width:44px;height:44px;">
      <div style="position:absolute;inset:-6px;border-radius:50%;background:rgba(34,197,94,.18);animation:mPing 2s infinite;"></div>
      <div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#22C55E,#16A34A);display:flex;align-items:center;justify-content:center;font-size:22px;border:3px solid #fff;box-shadow:0 4px 14px rgba(22,163,74,.45);">🚚</div>
    </div>
    <style>@keyframes mPing{0%{transform:scale(1);opacity:.7}70%,100%{transform:scale(1.6);opacity:0}}</style>
  `,
  iconSize:[44,44], iconAnchor:[22,22], popupAnchor:[0,-26], className:'',
});

let accuracyCircle = null;
let driverMarker   = null;
let isFirstFix     = true;
let watchId        = null;

/* ── GPS badge helper ── */
function setGpsState(state, text) {
  const badge = document.getElementById('gpsBadge');
  badge.className = 'gps-badge ' + state;
  document.getElementById('gpsText').textContent = text;
  const icons = { detecting:'🔄', active:'📡', fallback:'📶', error:'❌' };
  document.getElementById('gpsDot').textContent = icons[state] || '🔄';
}

/* ── Update marker & peta ── */
function updatePosition(lat, lng, accuracy) {
  const time = new Date().toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit', second:'2-digit'});

  const popupHtml = `
    <div class="popup-inner">
      <div class="popup-title">📍 Posisi Saya</div>
      <div class="popup-row">🌐 ${lat.toFixed(6)}, ${lng.toFixed(6)}</div>
      ${accuracy ? `<div class="popup-row">🎯 Akurasi ±${Math.round(accuracy)} m</div>` : ''}
      <div class="popup-row">🕐 ${time}</div>
    </div>`;

  if (driverMarker) {
    driverMarker.setLatLng([lat, lng]);
    driverMarker.getPopup().setContent(popupHtml);
  } else {
    driverMarker = L.marker([lat, lng], { icon: driverIcon })
      .addTo(map)
      .bindPopup(popupHtml, { maxWidth: 240 })
      .openPopup();
  }

  if (accuracy) {
    if (accuracyCircle) {
      accuracyCircle.setLatLng([lat, lng]).setRadius(accuracy);
    } else {
      accuracyCircle = L.circle([lat, lng], {
        radius: accuracy, color:'#3B82F6', fillColor:'#3B82F6',
        fillOpacity:.08, weight:1.5, dashArray:'5,5',
      }).addTo(map);
    }
    const pct = Math.max(0, Math.min(100, 100 - (accuracy / 200 * 100)));
    document.getElementById('accuracyWrap').style.display = 'flex';
    document.getElementById('accuracyFill').style.width   = pct + '%';
    document.getElementById('accuracyMeter').textContent  = '±' + Math.round(accuracy) + ' m';
  }

  document.getElementById('coordDisplay').textContent  = lat.toFixed(5) + ', ' + lng.toFixed(5);
  document.getElementById('gpsStatusText').textContent = '🛰️ Update: ' + time;

  if (isFirstFix) {
    map.flyTo([lat, lng], 16, { duration: 1.5 });
    isFirstFix = false;
  } else {
    map.panTo([lat, lng], { animate: true, duration: 0.6 });
  }

  axios.post('/driver/update-location', { lat, lng }).catch(() => {});
}

/* ════════════════════════════════════════════════
   GPS — pakai watchPosition sebagai sumber utama
   watchPosition jauh lebih realtime daripada
   getCurrentPosition + interval manual
════════════════════════════════════════════════ */
function startGPS() {
  if (!navigator.geolocation) {
    setGpsState('error', 'GPS tidak didukung');
    showGpsHelp('Browser ini tidak mendukung GPS.');
    return;
  }

  setGpsState('detecting', 'Meminta izin GPS...');

  /* getCurrentPosition dulu untuk respons cepat pertama kali */
  navigator.geolocation.getCurrentPosition(
    pos => {
      setGpsState('active', 'GPS Aktif ✓');
      updatePosition(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
    },
    err => handleGpsError(err),
    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
  );

  /* watchPosition — sumber utama realtime, update otomatis saat bergerak */
  watchId = navigator.geolocation.watchPosition(
    pos => {
      setGpsState('active', 'GPS Live 🛰️');
      updatePosition(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
    },
    err => handleGpsError(err),
    {
      enableHighAccuracy: true,
      maximumAge: 0,      /* selalu ambil posisi fresh */
      timeout: 20000,
    }
  );
}

function handleGpsError(err) {
  const msg = {
    1: 'Izin GPS ditolak',
    2: 'Sinyal GPS lemah',
    3: 'GPS timeout',
  };
  setGpsState('error', msg[err.code] || 'GPS error');
  showGpsHelp(err.code);
}

/* Tampilkan panduan sesuai jenis error */
function showGpsHelp(code) {
  const el = document.getElementById('gpsStatusText');
  if (code === 1) {
    el.innerHTML = '⚠️ Izin lokasi ditolak — <strong>klik ikon kunci 🔒 di address bar</strong> lalu izinkan Lokasi, kemudian refresh.';
  } else if (code === 2) {
    el.textContent = '⚠️ Sinyal GPS lemah. Coba pindah ke tempat lebih terbuka atau aktifkan WiFi.';
    /* Coba lagi otomatis setelah 8 detik */
    setTimeout(() => {
      if (watchId !== null) navigator.geolocation.clearWatch(watchId);
      startGPS();
    }, 8000);
  } else if (code === 3) {
    el.textContent = '⚠️ GPS timeout. Mencoba ulang...';
    setTimeout(() => {
      if (watchId !== null) navigator.geolocation.clearWatch(watchId);
      startGPS();
    }, 5000);
  } else {
    el.textContent = '⚠️ ' + code;
  }
}

/* Mulai GPS */
startGPS();
</script>
@endsection

@endsection