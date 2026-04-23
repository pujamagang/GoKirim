@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.customer')
@section('page_title', 'Profil Driver')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; }
:root {
  --green-50:  #F0FDF4; --green-100: #DCFCE7;
  --green-400: #4ADE80; --green-500: #22C55E;
  --green-600: #16A34A; --green-700: #15803D;
  --green-800: #166534; --green-900: #14532D;
  --text-main: #0F172A; --text-muted: #94A3B8;
  --border: #E2E8F0;    --bg-base: #F8FAFC;
  --radius: 14px;
  --shadow-sm: 0 1px 3px rgba(0,0,0,.07);
  --shadow-md: 0 4px 16px rgba(0,0,0,.09);
}

.profil-wrap { max-width: 860px; }

/* ── BACK BUTTON ── */
.btn-back {
  display: inline-flex; align-items: center; gap: 7px;
  font-size: 13px; font-weight: 700; color: var(--green-700);
  background: var(--green-50); border: 1.5px solid var(--green-100);
  padding: 8px 16px; border-radius: 10px;
  text-decoration: none; margin-bottom: 20px;
  transition: background .15s;
}
.btn-back:hover { background: var(--green-100); }

/* ── HERO CARD ── */
.hero-card {
  background: linear-gradient(165deg, var(--green-700) 0%, var(--green-900) 100%);
  border-radius: var(--radius); padding: 32px 28px;
  color: #fff; box-shadow: var(--shadow-md);
  margin-bottom: 20px; position: relative; overflow: hidden;
  display: flex; align-items: center; gap: 28px;
}
.hero-card::before {
  content: ''; position: absolute; top: -60px; right: -60px;
  width: 200px; height: 200px; border-radius: 50%;
  background: rgba(255,255,255,.04);
}
.hero-card::after {
  content: ''; position: absolute; bottom: -40px; left: -40px;
  width: 140px; height: 140px; border-radius: 50%;
  background: rgba(255,255,255,.04);
}
.hero-avatar {
  width: 96px; height: 96px; border-radius: 50%; flex-shrink: 0;
  border: 4px solid rgba(255,255,255,.3);
  box-shadow: 0 8px 24px rgba(0,0,0,.25);
  object-fit: cover; position: relative; z-index: 1;
}
.hero-avatar-fallback {
  width: 96px; height: 96px; border-radius: 50%; flex-shrink: 0;
  background: linear-gradient(135deg, var(--green-400), var(--green-600));
  display: flex; align-items: center; justify-content: center;
  font-size: 36px; font-weight: 800; color: #fff;
  border: 4px solid rgba(255,255,255,.3);
  box-shadow: 0 8px 24px rgba(0,0,0,.25);
  position: relative; z-index: 1;
}
.hero-info { flex: 1; position: relative; z-index: 1; }
.hero-name { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
.hero-email { font-size: 13px; color: rgba(255,255,255,.6); margin-bottom: 10px; }
.hero-badges { display: flex; flex-wrap: wrap; gap: 8px; }
.hero-badge {
  display: inline-flex; align-items: center; gap: 5px;
  background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.2);
  color: #fff; font-size: 12px; font-weight: 700;
  padding: 5px 12px; border-radius: 100px;
}

/* ── STATS ROW ── */
.stats-row {
  display: grid; grid-template-columns: repeat(4, 1fr);
  gap: 14px; margin-bottom: 20px;
}
@media(max-width:700px){ .stats-row{ grid-template-columns: repeat(2,1fr); } }

.stat-box {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: var(--radius); padding: 18px 16px;
  text-align: center; box-shadow: var(--shadow-sm);
}
.stat-box-val   { font-size: 26px; font-weight: 800; color: var(--green-700); line-height: 1; }
.stat-box-label { font-size: 11px; font-weight: 700; color: var(--text-muted); margin-top: 5px; text-transform: uppercase; letter-spacing: .6px; }

/* ── GRID 2 COL ── */
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
@media(max-width:700px){ .two-col{ grid-template-columns: 1fr; } }

/* ── CARD ── */
.info-card {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: var(--radius); box-shadow: var(--shadow-sm);
  overflow: hidden;
}
.info-card-header {
  padding: 14px 20px; border-bottom: 1.5px solid var(--border);
  font-size: 13.5px; font-weight: 700; background: var(--bg-base);
  display: flex; align-items: center; gap: 7px; color: var(--text-main);
}
.info-card-body { padding: 18px 20px; }

/* ── INFO ROWS ── */
.info-row {
  display: flex; align-items: center; justify-content: space-between;
  padding: 10px 0; border-bottom: 1px solid var(--border);
  font-size: 13.5px;
}
.info-row:last-child { border-bottom: none; }
.info-row-label { color: var(--text-muted); font-weight: 600; font-size: 12.5px; }
.info-row-val   { font-weight: 700; color: var(--text-main); }

/* ── RATING STARS ── */
.stars { display: flex; gap: 2px; }
.star  { font-size: 16px; color: #FCD34D; }
.star.empty { color: #E2E8F0; }

/* ── RATING LIST ── */
.rating-item {
  display: flex; gap: 12px; align-items: flex-start;
  padding: 12px 0; border-bottom: 1px solid var(--border);
}
.rating-item:last-child { border-bottom: none; }
.rating-avatar {
  width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
  background: linear-gradient(135deg, #3B82F6, #2563EB);
  display: flex; align-items: center; justify-content: center;
  font-size: 13px; font-weight: 800; color: #fff;
}
.rating-name    { font-size: 13px; font-weight: 700; color: var(--text-main); }
.rating-comment { font-size: 12.5px; color: var(--text-muted); margin-top: 3px; }
.rating-date    { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

/* ── ORDER LIST ── */
.order-item {
  display: flex; align-items: center; justify-content: space-between;
  padding: 10px 0; border-bottom: 1px solid var(--border);
  font-size: 13px;
}
.order-item:last-child { border-bottom: none; }
.order-id    { font-weight: 700; color: var(--green-700); }
.order-dest  { color: var(--text-muted); font-size: 12px; margin-top: 2px; }
.badge-selesai {
  background: var(--green-50); color: var(--green-700);
  border: 1px solid var(--green-100);
  font-size: 11px; font-weight: 700;
  padding: 3px 10px; border-radius: 100px;
}

/* ── EMPTY ── */
.empty-state { text-align: center; padding: 32px 16px; color: var(--text-muted); }
.empty-state .icon { font-size: 36px; margin-bottom: 10px; }
.empty-state p { font-size: 13px; }

/* ── CHAT BTN (untuk customer) ── */
.btn-chat {
  display: inline-flex; align-items: center; gap: 8px;
  background: linear-gradient(135deg, var(--green-500), var(--green-700));
  color: #fff; font-size: 13.5px; font-weight: 700;
  padding: 11px 24px; border-radius: 10px; text-decoration: none;
  box-shadow: 0 4px 12px rgba(22,163,74,.28);
  transition: transform .2s, box-shadow .2s;
}
.btn-chat:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(22,163,74,.34); }

.fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .45s ease forwards; }
@keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
.fade-in:nth-child(1){ animation-delay:.04s }
.fade-in:nth-child(2){ animation-delay:.09s }
.fade-in:nth-child(3){ animation-delay:.14s }
.fade-in:nth-child(4){ animation-delay:.19s }
</style>

<div class="profil-wrap">

  {{-- Back button --}}
  <a href="javascript:history.back()" class="btn-back">← Kembali</a>

  {{-- HERO --}}
  <div class="hero-card fade-in">
    @if($driver->photo)
      <img src="{{ asset('storage/'.$driver->photo) }}" alt="Foto" class="hero-avatar">
    @else
      <div class="hero-avatar-fallback">
        {{ strtoupper(substr($driver->name, 0, 1)) }}
      </div>
    @endif
    <div class="hero-info">
      <div class="hero-name">{{ $driver->name }}</div>
      <div class="hero-email">{{ $driver->email }}</div>
      <div class="hero-badges">
        <span class="hero-badge">🚚 Driver</span>
        @if($driver->vehicle_type)
          <span class="hero-badge">
            {{ $driver->vehicle_type === 'motor' ? '🏍️' : '🚗' }}
            {{ ucfirst($driver->vehicle_type) }}
          </span>
        @endif
        @if($driver->plate_number)
          <span class="hero-badge">🔢 {{ strtoupper($driver->plate_number) }}</span>
        @endif
        @if($avgRating > 0)
          <span class="hero-badge">⭐ {{ number_format($avgRating, 1) }} / 5</span>
        @endif
      </div>
    </div>

    {{-- Tombol chat hanya untuk customer --}}
    @if(auth()->user()->role === 'customer' || auth()->user()->role === 'user')
      @php
        $activeOrder = \App\Models\Order::where('driver_id', $driver->id)
          ->where('user_id', auth()->id())
          ->whereIn('status', ['diproses'])->first();
      @endphp
      @if($activeOrder)
        <a href="{{ route('customer.chat', $activeOrder->id) }}" class="btn-chat" style="position:relative;z-index:1;">
          💬 Chat Driver
        </a>
      @endif
    @endif
  </div>

  {{-- STATS --}}
  <div class="stats-row fade-in">
    <div class="stat-box">
      <div class="stat-box-val">{{ $totalCompleted }}</div>
      <div class="stat-box-label">Total Order Selesai</div>
    </div>
    <div class="stat-box">
      <div class="stat-box-val">{{ $completedToday }}</div>
      <div class="stat-box-label">Selesai Hari Ini</div>
    </div>
    <div class="stat-box">
      <div class="stat-box-val">{{ $totalRatings }}</div>
      <div class="stat-box-label">Total Ulasan</div>
    </div>
    <div class="stat-box">
      <div class="stat-box-val">{{ $avgRating > 0 ? number_format($avgRating, 1) : '—' }}</div>
      <div class="stat-box-label">Rating Rata-rata</div>
    </div>
  </div>

  {{-- INFO + RATING --}}
  <div class="two-col">

    {{-- Info Driver --}}
    <div class="info-card fade-in">
      <div class="info-card-header">👤 Info Driver</div>
      <div class="info-card-body">
        <div class="info-row">
          <span class="info-row-label">Nama</span>
          <span class="info-row-val">{{ $driver->name }}</span>
        </div>
        <div class="info-row">
          <span class="info-row-label">No. Telepon</span>
          <span class="info-row-val">{{ $driver->phone ?? '—' }}</span>
        </div>
        @if($driver->vehicle_type)
        <div class="info-row">
          <span class="info-row-label">Kendaraan</span>
          <span class="info-row-val">
            {{ $driver->vehicle_type === 'motor' ? '🏍️' : '🚗' }}
            {{ ucfirst($driver->vehicle_type) }}
          </span>
        </div>
        @endif
        @if($driver->plate_number)
        <div class="info-row">
          <span class="info-row-label">Plat Nomor</span>
          <span class="info-row-val" style="font-family:monospace;letter-spacing:.5px">
            {{ strtoupper($driver->plate_number) }}
          </span>
        </div>
        @endif
        <div class="info-row">
          <span class="info-row-label">Bergabung Sejak</span>
          <span class="info-row-val">
            {{ \Carbon\Carbon::parse($driver->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
          </span>
        </div>
        <div class="info-row">
          <span class="info-row-label">Rating</span>
          <span class="info-row-val">
            <div class="stars">
              @for($i = 1; $i <= 5; $i++)
                <span class="star {{ $i <= round($avgRating) ? '' : 'empty' }}">★</span>
              @endfor
            </div>
          </span>
        </div>
      </div>
    </div>

    {{-- Order Terakhir --}}
    <div class="info-card fade-in">
      <div class="info-card-header">📦 Order Terakhir</div>
      <div class="info-card-body">
        @forelse($recentOrders as $order)
          <div class="order-item">
            <div>
              <div class="order-id">#{{ $order->id }}</div>
              <div class="order-dest">{{ Str::limit($order->destination_address ?? $order->alamat_tujuan ?? 'Tujuan tidak tersedia', 35) }}</div>
              <div class="order-dest">{{ \Carbon\Carbon::parse($order->updated_at)->locale('id')->isoFormat('D MMM YYYY') }}</div>
            </div>
            <span class="badge-selesai">✅ Selesai</span>
          </div>
        @empty
          <div class="empty-state">
            <div class="icon">📦</div>
            <p>Belum ada order selesai.</p>
          </div>
        @endforelse
      </div>
    </div>

  </div>

  {{-- ULASAN --}}
  <div class="info-card fade-in" style="margin-bottom:20px">
    <div class="info-card-header">
      ⭐ Ulasan Customer
      @if($totalRatings > 0)
        <span style="font-size:12px;font-weight:600;color:var(--text-muted);margin-left:4px">({{ $totalRatings }})</span>
      @endif
    </div>
    <div class="info-card-body">
      @forelse($ratings as $rating)
        <div class="rating-item">
          <div class="rating-avatar">
            {{ strtoupper(substr($rating->user->name ?? 'U', 0, 1)) }}
          </div>
          <div style="flex:1">
            <div class="rating-name">{{ $rating->user->name ?? 'Customer' }}</div>
            <div class="stars" style="margin:3px 0">
              @for($i = 1; $i <= 5; $i++)
                <span class="star {{ $i <= $rating->rating ? '' : 'empty' }}" style="font-size:13px">★</span>
              @endfor
            </div>
            @if($rating->comment ?? $rating->ulasan ?? null)
              <div class="rating-comment">{{ $rating->comment ?? $rating->ulasan }}</div>
            @endif
            <div class="rating-date">
              {{ \Carbon\Carbon::parse($rating->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
            </div>
          </div>
        </div>
      @empty
        <div class="empty-state">
          <div class="icon">⭐</div>
          <p>Belum ada ulasan untuk driver ini.</p>
        </div>
      @endforelse
    </div>
  </div>

</div>
@endsection