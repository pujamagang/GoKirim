@extends('layouts.driver')
@section('page_title', 'Navigasi')
@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@600&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; }

:root {
  --green-50:  #F0FDF4;
  --green-100: #DCFCE7;
  --green-500: #22C55E;
  --green-600: #16A34A;
  --green-700: #15803D;
  --blue-50:   #EFF6FF;
  --blue-500:  #3B82F6;
  --blue-600:  #2563EB;
  --red-50:    #FEF2F2;
  --red-500:   #EF4444;
  --red-600:   #DC2626;
  --amber-50:  #FFFBEB;
  --amber-500: #F59E0B;
  --text-main:  #0F172A;
  --text-sub:   #475569;
  --text-muted: #94A3B8;
  --border:     #E2E8F0;
  --bg-base:    #F8FAFC;
  --radius:     14px;
  --shadow-sm:  0 1px 3px rgba(0,0,0,.07);
  --shadow-md:  0 4px 16px rgba(0,0,0,.09);
  --shadow-lg:  0 10px 32px rgba(0,0,0,.13);
}

/* ── PAGE HEADER ── */
.page-header {
  display: flex; align-items: center;
  justify-content: space-between;
  margin-bottom: 22px;
}
.page-header h1 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 22px; font-weight: 800;
  letter-spacing: -0.5px; color: var(--text-main);
}
.page-header p { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

/* ── LAYOUT ── */
.nav-layout {
  display: grid;
  grid-template-columns: 310px 1fr;
  gap: 20px;
  align-items: start;
}
@media(max-width:960px){ .nav-layout{ grid-template-columns: 1fr; } }

/* ══════════════════════════
   ORDER PANEL
══════════════════════════ */
.order-panel {
  background: #fff;
  border: 1.5px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
}
.panel-header {
  padding: 15px 20px;
  border-bottom: 1.5px solid var(--border);
  font-size: 13.5px; font-weight: 700;
  background: var(--bg-base);
  display: flex; align-items: center; gap: 7px;
  color: var(--text-main);
}

.od-item {
  padding: 14px 20px;
  border-bottom: 1px solid var(--border);
}
.od-item:last-of-type { border-bottom: none; }
.od-label {
  font-size: 10.5px; font-weight: 700;
  text-transform: uppercase; letter-spacing: .7px;
  color: var(--text-muted); margin-bottom: 5px;
}
.od-val {
  font-size: 13.5px; font-weight: 700;
  color: var(--text-main);
}

/* Route visual */
.route-visual {
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
}
.route-line {
  display: flex; flex-direction: column; gap: 0;
}
.route-stop {
  display: flex; align-items: flex-start; gap: 12px;
}
.route-stop-dot {
  width: 12px; height: 12px;
  border-radius: 50%;
  flex-shrink: 0;
  margin-top: 3px;
  border: 2.5px solid;
}
.route-stop-dot.pickup { border-color: var(--blue-500); background: var(--blue-50); }
.route-stop-dot.dest   { border-color: var(--red-500);  background: var(--red-50); }
.route-connector-line {
  width: 1.5px; height: 22px;
  background: var(--border);
  margin-left: 5px;
}
.route-stop-text { font-size: 12.5px; font-weight: 600; color: var(--text-main); line-height: 1.4; }
.route-stop-label { font-size: 10.5px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 2px; }

/* Nav buttons */
.nav-buttons { padding: 16px 20px; display: flex; flex-direction: column; gap: 10px; }
.btn-nav {
  display: flex; align-items: center; justify-content: center;
  gap: 8px; width: 100%;
  border: none; border-radius: 10px;
  padding: 11px 16px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13px; font-weight: 700; cursor: pointer;
  transition: transform .15s, box-shadow .15s;
  text-decoration: none;
}
.btn-nav:hover { transform: translateY(-2px); }
.btn-nav-blue {
  background: linear-gradient(135deg, #3B82F6, #2563EB);
  color: #fff;
  box-shadow: 0 4px 12px rgba(59,130,246,.3);
}
.btn-nav-red {
  background: linear-gradient(135deg, #EF4444, #DC2626);
  color: #fff;
  box-shadow: 0 4px 12px rgba(239,68,68,.28);
}

/* Distance info strip */
.info-strip {
  display: grid; grid-template-columns: 1fr 1fr;
  border-top: 1.5px solid var(--border);
}
.info-strip-item {
  padding: 12px 16px; text-align: center;
  border-right: 1px solid var(--border);
}
.info-strip-item:last-child { border-right: none; }
.info-strip-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--text-muted); margin-bottom: 4px; }
.info-strip-val   { font-size: 15px; font-weight: 800; color: var(--text-main); font-family: 'JetBrains Mono', monospace; }

.empty-order {
  text-align: center; padding: 50px 20px;
  color: var(--text-muted);
}

/* ══════════════════════════
   MAP CARD
══════════════════════════ */
.map-card {
  background: #fff;
  border: 1.5px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
}
.map-header {
  display: flex; align-items: center;
  justify-content: space-between;
  padding: 14px 20px;
  border-bottom: 1.5px solid var(--border);
  background: var(--bg-base);
}
.map-title {
  font-size: 13.5px; font-weight: 700;
  color: var(--text-main); display: flex; align-items: center; gap: 7px;
}

/* GPS Badge */
.gps-badge {
  display: flex; align-items: center; gap: 6px;
  font-size: 11.5px; font-weight: 700;
  padding: 4px 12px; border-radius: 100px;
  transition: background .3s, color .3s;
}
.gps-badge.detecting { background: #F1F5F9; color: var(--text-muted); }
.gps-badge.active    { background: var(--green-50); color: var(--green-700); border: 1.5px solid var(--green-100); }
.gps-badge.fallback  { background: var(--amber-50); color: #92400E; border: 1.5px solid #FDE68A; }
.gps-badge.error     { background: var(--red-50); color: var(--red-600); border: 1.5px solid #FECACA; }
.gps-dot { width:7px; height:7px; border-radius:50%; background:var(--green-500); animation: blink 1.6s infinite; }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

#navMap { width: 100%; height: 500px; z-index: 1; }

/* Legend */
.map-legend {
  display: flex; align-items: center; gap: 16px;
  padding: 10px 20px; border-top: 1px solid var(--border);
  background: var(--bg-base);
}
.legend-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-sub); font-weight: 600; }
.legend-dot  { width: 10px; height: 10px; border-radius: 50%; }

.map-footer {
  padding: 9px 20px;
  border-top: 1px solid var(--border);
  font-size: 12px; color: var(--text-muted);
  display: flex; align-items: center; justify-content: space-between;
}
.coord-display {
  font-family: 'JetBrains Mono', monospace;
  font-size: 11px; color: var(--blue-600); font-weight: 600;
}

/* Leaflet popup */
.leaflet-popup-content-wrapper {
  border-radius: 12px !important;
  box-shadow: var(--shadow-lg) !important;
  font-family: 'Plus Jakarta Sans', sans-serif !important;
  border: 1.5px solid var(--border) !important;
}
.leaflet-popup-tip { background: #fff !important; }
.popup-title { font-weight: 800; font-size: 13px; color: var(--text-main); margin-bottom: 4px; }
.popup-sub   { font-size: 12px; color: var(--text-sub); }

/* ── ANIMATIONS ── */
.fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .45s ease forwards; }
@keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
.fade-in:nth-child(1){ animation-delay:.04s }
.fade-in:nth-child(2){ animation-delay:.1s }
.fade-in:nth-child(3){ animation-delay:.16s }
</style>


{{-- PAGE HEADER --}}
<div class="page-header fade-in">
  <div>
    <h1>🗺️ Navigasi</h1>
    <p>Arahkan ke lokasi customer secara realtime</p>
  </div>
</div>

<div class="nav-layout">

  {{-- ── ORDER PANEL ── --}}
  <div class="order-panel fade-in">
    <div class="panel-header">📦 Order Aktif</div>

    @if($activeOrder)

    {{-- Resi & Customer --}}
    <div class="od-item">
      <div class="od-label">Nomor Resi</div>
      <div class="od-val" style="font-family:'JetBrains Mono',monospace;color:var(--green-700)">
        {{ $activeOrder->resi ?? '#'.str_pad($activeOrder->id,5,'0',STR_PAD_LEFT) }}
      </div>
    </div>
    <div class="od-item">
      <div class="od-label">Customer</div>
      <div class="od-val">👤 {{ $activeOrder->user->name ?? '-' }}</div>
    </div>
    <div class="od-item">
      <div class="od-label">Harga</div>
      <div class="od-val" style="color:var(--green-700)">
        Rp {{ number_format($activeOrder->price) }}
      </div>
    </div>

    {{-- Route visual --}}
    <div class="route-visual">
      <div class="od-label" style="margin-bottom:12px">Rute Perjalanan</div>
      <div class="route-line">
        <div class="route-stop">
          <div class="route-stop-dot pickup"></div>
          <div>
            <div class="route-stop-label">Jemput</div>
            <div class="route-stop-text">{{ $activeOrder->pickup_location }}</div>
          </div>
        </div>
        <div class="route-connector-line"></div>
        <div class="route-stop">
          <div class="route-stop-dot dest"></div>
          <div>
            <div class="route-stop-label">Tujuan</div>
            <div class="route-stop-text">{{ $activeOrder->destination }}</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Distance/ETA strip --}}
    <div class="info-strip">
      <div class="info-strip-item">
        <div class="info-strip-label">Jarak Est.</div>
        <div class="info-strip-val" id="distInfo">—</div>
      </div>
      <div class="info-strip-item">
        <div class="info-strip-label">GPS Status</div>
        <div class="info-strip-val" id="gpsShort" style="font-size:11px">...</div>
      </div>
    </div>

    {{-- Navigate buttons --}}
    <div class="nav-buttons">
      <a href="https://www.google.com/maps/search/{{ urlencode($activeOrder->pickup_location) }}"
         target="_blank" class="btn-nav btn-nav-blue">
        🧭 Navigasi ke Pickup
      </a>
      <a href="https://www.google.com/maps/search/{{ urlencode($activeOrder->destination) }}"
         target="_blank" class="btn-nav btn-nav-red">
        🎯 Navigasi ke Tujuan
      </a>
    </div>

    @else
    <div class="empty-order">
      <div style="font-size:40px;margin-bottom:12px">📭</div>
      <p style="font-size:13px;font-weight:700;color:var(--text-main)">Tidak ada order aktif</p>
      <p style="font-size:12px;margin-top:4px">Terima order terlebih dahulu</p>
    </div>
    @endif
  </div>

  {{-- ── MAP CARD ── --}}
  <div class="map-card fade-in">
    <div class="map-header">
      <div class="map-title">📍 Peta Realtime</div>
      <div class="gps-badge detecting" id="gpsBadge">
        <span id="gpsIcon">🔄</span>
        <span id="gpsText">Mendeteksi...</span>
      </div>
    </div>

    <div id="navMap"></div>

    {{-- Legend --}}
    <div class="map-legend">
      <div class="legend-item">
        <div class="legend-dot" style="background:#22C55E;border:2px solid #fff;box-shadow:0 0 0 1.5px #22C55E"></div>
        Posisi Anda
      </div>
      <div class="legend-item">
        <div class="legend-dot" style="background:#3B82F6"></div>
        Titik Pickup
      </div>
      <div class="legend-item">
        <div class="legend-dot" style="background:#EF4444"></div>
        Tujuan
      </div>
    </div>

    <div class="map-footer">
      <span>🛰️ Posisi diperbarui otomatis</span>
      <span class="coord-display" id="coordDisplay">—</span>
    </div>
  </div>

</div>


@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

/* ═══════════════════════
   MAP INIT
═══════════════════════ */
const DEFAULT_LAT = -7.3605;
const DEFAULT_LNG = 109.9076;

const map = L.map('navMap', { zoomControl: true })
  .setView([DEFAULT_LAT, DEFAULT_LNG], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© <a href="https://openstreetmap.org">OpenStreetMap</a>',
  maxZoom: 19,
}).addTo(map);

/* ── ICONS ── */
const driverIcon = L.divIcon({
  html: `
    <div style="position:relative;width:42px;height:42px;">
      <div style="position:absolute;inset:-8px;border-radius:50%;background:rgba(34,197,94,.18);animation:ping 2s infinite;"></div>
      <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#22C55E,#15803D);display:flex;align-items:center;justify-content:center;font-size:20px;border:3px solid #fff;box-shadow:0 4px 14px rgba(22,163,74,.4);">🚚</div>
    </div>
    <style>@keyframes ping{0%{transform:scale(1);opacity:.7}70%{transform:scale(1.7);opacity:0}100%{transform:scale(1.7);opacity:0}}</style>
  `,
  iconSize: [42,42], iconAnchor: [21,21], popupAnchor: [0,-24], className: '',
});

const pickupIcon = L.divIcon({
  html: `<div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3B82F6,#2563EB);display:flex;align-items:center;justify-content:center;font-size:17px;border:3px solid #fff;box-shadow:0 4px 12px rgba(59,130,246,.4);">📍</div>`,
  iconSize: [36,36], iconAnchor: [18,18], popupAnchor: [0,-20], className: '',
});

const destIcon = L.divIcon({
  html: `<div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#EF4444,#DC2626);display:flex;align-items:center;justify-content:center;font-size:17px;border:3px solid #fff;box-shadow:0 4px 12px rgba(239,68,68,.4);">🎯</div>`,
  iconSize: [36,36], iconAnchor: [18,18], popupAnchor: [0,-20], className: '',
});

/* ── PLACE ORDER MARKERS (from DB coords or geocode) ── */
@if($activeOrder)
  @if($activeOrder->pickup_lat && $activeOrder->pickup_lng)
    L.marker([{{ $activeOrder->pickup_lat }}, {{ $activeOrder->pickup_lng }}], { icon: pickupIcon })
      .addTo(map)
      .bindPopup('<div class="popup-title">📍 Titik Pickup</div><div class="popup-sub">{{ addslashes($activeOrder->pickup_location) }}</div>');
  @endif

  @if($activeOrder->dest_lat && $activeOrder->dest_lng)
    L.marker([{{ $activeOrder->dest_lat }}, {{ $activeOrder->dest_lng }}], { icon: destIcon })
      .addTo(map)
      .bindPopup('<div class="popup-title">🎯 Tujuan</div><div class="popup-sub">{{ addslashes($activeOrder->destination) }}</div>');
  @endif
@endif

/* ══════════════════════
   GPS HELPER
══════════════════════ */
let driverMarker    = null;
let accuracyCircle  = null;
let isFirstFix      = true;

function setGpsState(state, text) {
  const badge = document.getElementById('gpsBadge');
  const icon  = document.getElementById('gpsIcon');
  const label = document.getElementById('gpsText');
  badge.className = 'gps-badge ' + state;
  label.textContent = text;
  const icons = { detecting:'🔄', active:'📡', fallback:'📶', error:'❌' };
  icon.textContent  = icons[state] || '🔄';
  const short = { detecting:'...', active:'Live', fallback:'IP', error:'Off' };
  const el = document.getElementById('gpsShort');
  if (el) el.textContent = short[state] || '...';
}

function updateMarker(lat, lng, accuracy) {
  const popupHtml = `
    <div class="popup-title">🚚 Posisi Anda</div>
    <div class="popup-sub">📌 ${lat.toFixed(5)}, ${lng.toFixed(5)}</div>
    ${accuracy ? `<div class="popup-sub" style="margin-top:3px">🎯 ±${Math.round(accuracy)} m</div>` : ''}
  `;

  if (driverMarker) {
    driverMarker.setLatLng([lat, lng]);
    driverMarker.getPopup().setContent(popupHtml);
  } else {
    driverMarker = L.marker([lat, lng], { icon: driverIcon })
      .addTo(map).bindPopup(popupHtml).openPopup();
  }

  if (accuracy) {
    if (accuracyCircle) {
      accuracyCircle.setLatLng([lat, lng]).setRadius(accuracy);
    } else {
      accuracyCircle = L.circle([lat, lng], {
        radius: accuracy, color: '#3B82F6',
        fillColor: '#3B82F6', fillOpacity: .07,
        weight: 1.5, dashArray: '5,4',
      }).addTo(map);
    }
  }

  document.getElementById('coordDisplay').textContent = lat.toFixed(5) + ', ' + lng.toFixed(5);

  /* Update jarak ke tujuan */
  @if($activeOrder && $activeOrder->dest_lat && $activeOrder->dest_lng)
  const destLat = {{ $activeOrder->dest_lat }};
  const destLng = {{ $activeOrder->dest_lng }};
  const R = 6371;
  const dLat = (destLat - lat) * Math.PI / 180;
  const dLon = (destLng - lng) * Math.PI / 180;
  const a = Math.sin(dLat/2)**2 + Math.cos(lat*Math.PI/180)*Math.cos(destLat*Math.PI/180)*Math.sin(dLon/2)**2;
  const dist = R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
  const distEl = document.getElementById('distInfo');
  if (distEl) distEl.textContent = dist < 1 ? Math.round(dist*1000)+'m' : dist.toFixed(1)+'km';
  @endif

  if (isFirstFix) {
    map.flyTo([lat, lng], 16, { duration: 1.6 });
    isFirstFix = false;
  } else {
    map.panTo([lat, lng], { animate: true, duration: .7 });
  }

  axios.post('/driver/update-location', { lat, lng }).catch(() => {});
}

/* ══════════════════════
   FALLBACK IP
══════════════════════ */
function fallbackByIP() {
  setGpsState('fallback', 'Lokasi via IP...');
  fetch('https://ipapi.co/json/')
    .then(r => r.json())
    .then(d => {
      if (d.latitude && d.longitude) {
        setGpsState('fallback', 'Perkiraan (IP)');
        updateMarker(d.latitude, d.longitude, null);
      } else {
        setGpsState('error', 'Lokasi gagal');
      }
    })
    .catch(() => setGpsState('error', 'Lokasi gagal'));
}

/* ══════════════════════
   MAIN GPS
══════════════════════ */
if (navigator.geolocation) {
  setGpsState('detecting', 'Mendeteksi...');

  navigator.geolocation.getCurrentPosition(
    pos => {
      setGpsState('active', 'GPS Aktif ✓');
      updateMarker(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
    },
    err => {
      const m = { 1:'Izin ditolak', 2:'Sinyal lemah', 3:'Timeout' };
      setGpsState('error', m[err.code] || 'GPS error');
      fallbackByIP();
    },
    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
  );

  navigator.geolocation.watchPosition(
    pos => {
      setGpsState('active', 'GPS Live 🛰️');
      updateMarker(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
    },
    () => {},
    { enableHighAccuracy: true, maximumAge: 5000 }
  );
} else {
  setGpsState('error', 'Tidak didukung');
  fallbackByIP();
}
</script>
@endsection
@endsection