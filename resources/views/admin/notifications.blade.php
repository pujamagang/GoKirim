@extends('layouts.admin')

@section('page_title', 'Notifikasi & Alert')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-100:#DCFCE7;--green-500:#22C55E;--green-600:#16A34A;--green-700:#15803D;--green-800:#166534;
    --border:#D1F0E0;--bg-base:#F2FBF6;--text-main:#1A2E1E;--text-muted:#6B8F78;
    --shadow-sm:0 1px 4px rgba(22,163,74,0.08);--shadow-lg:0 8px 32px rgba(22,163,74,0.14);--radius:16px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  .notif-wrap{font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main);}

  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;}
  .page-header-left h1{font-size:24px;font-weight:800;letter-spacing:-0.4px;}
  .page-header-left p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  .btn-broadcast{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,var(--green-500),var(--green-700));color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;padding:10px 20px;border-radius:10px;border:none;cursor:pointer;box-shadow:0 4px 14px rgba(22,163,74,.30);transition:transform .2s,box-shadow .2s;}
  .btn-broadcast:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(22,163,74,.38);}

  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:20px 18px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;}
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0;}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-teal::after{background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}
  .sc-red::after{background:linear-gradient(90deg,#EF4444,#F87171);}
  .stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;}
  .sc-green .stat-icon{background:#DCFCE7;}.sc-teal .stat-icon{background:#CCFBF1;}.sc-amber .stat-icon{background:#FFFBEB;}.sc-red .stat-icon{background:#FEF2F2;}
  .stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:5px;}
  .stat-value{font-size:28px;font-weight:800;color:var(--text-main);margin-bottom:6px;}
  .stat-sub{font-size:12px;color:var(--text-muted);}
  .stat-sub .up{color:var(--green-600);font-weight:700;}.stat-sub .down{color:#EF4444;font-weight:700;}

  .two-col{display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;}
  @media(max-width:900px){.two-col{grid-template-columns:1fr;}}

  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1.5px solid var(--border);}
  .table-title{font-size:14.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .table-count-pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}

  .notif-list{max-height:580px;overflow-y:auto;}
  .notif-item{display:flex;align-items:flex-start;gap:14px;padding:16px 22px;border-bottom:1px solid var(--border);transition:background .15s;cursor:pointer;}
  .notif-item:last-child{border-bottom:none;}
  .notif-item:hover{background:#F5FDF8;}
  .notif-item.unread{background:#F0FDF4;}

  .notif-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
  .ni-order  {background:#DCFCE7;}
  .ni-payment{background:#FFFBEB;}
  .ni-alert  {background:#FEF2F2;}
  .ni-system {background:#EFF6FF;}
  .ni-driver {background:#F5F3FF;}

  .notif-body{flex:1;}
  .notif-title{font-size:13.5px;font-weight:700;color:var(--text-main);margin-bottom:3px;}
  .notif-desc{font-size:12.5px;color:var(--text-muted);line-height:1.5;}
  .notif-time{font-size:11px;color:var(--text-muted);margin-top:5px;}

  .unread-dot{width:8px;height:8px;border-radius:50%;background:var(--green-500);flex-shrink:0;margin-top:6px;}

  .btn-read-all{font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;color:var(--green-600);background:none;border:none;cursor:pointer;}
  .btn-read-all:hover{text-decoration:underline;}

  .broadcast-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .broadcast-header{padding:18px 22px;border-bottom:1.5px solid var(--border);}
  .broadcast-header .table-title{font-size:14.5px;font-weight:700;}
  .broadcast-body{padding:20px 22px;}
  .form-group{margin-bottom:14px;}
  .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);margin-bottom:6px;}
  .form-control{width:100%;background:var(--bg-base);border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;transition:border-color .2s,box-shadow .2s;}
  .form-control::placeholder{color:#A3B9AC;}
  .form-control:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);background:#fff;}
  textarea.form-control{resize:vertical;min-height:100px;}
  .btn-send{width:100%;padding:11px;border-radius:10px;border:none;background:linear-gradient(135deg,var(--green-500),var(--green-700));font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(22,163,74,.28);transition:transform .2s,box-shadow .2s;margin-top:4px;}
  .btn-send:hover{transform:translateY(-1px);box-shadow:0 6px 16px rgba(22,163,74,.36);}

  .type-chip{display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:700;padding:3px 10px;border-radius:100px;}
  .tc-order  {background:#DCFCE7;color:var(--green-700);}
  .tc-payment{background:#FFFBEB;color:#D97706;}
  .tc-alert  {background:#FEF2F2;color:#DC2626;}
  .tc-system {background:#EFF6FF;color:#2563EB;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}.fade-in:nth-child(4){animation-delay:.16s}
</style>


<div class="notif-wrap">

  <div class="page-header">
    <div class="page-header-left">
      <h1>🔔 Notifikasi & Alert</h1>
      <p>Pantau dan kirim notifikasi ke pengguna GoKirim</p>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">🔔</div>
      <div class="stat-label">Total Notifikasi</div>
      <div class="stat-value">{{ $notifications->count() }}</div>
      <div class="stat-sub"><span class="up">Hari ini</span></div>
    </div>
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">🔴</div>
      <div class="stat-label">Belum Dibaca</div>
      <div class="stat-value">{{ $notifications->where('is_read', false)->count() }}</div>
      <div class="stat-sub"><span class="down">Perlu tindakan</span></div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">📣</div>
      <div class="stat-label">Broadcast Terkirim</div>
      <div class="stat-value">{{ isset($broadcasts) ? $broadcasts->count() : 0 }}</div>
      <div class="stat-sub"><span class="up">Bulan ini</span></div>
    </div>
    <div class="stat-card sc-red fade-in">
      <div class="stat-icon">🚨</div>
      <div class="stat-label">Alert Sistem</div>
      <div class="stat-value">{{ $notifications->where('type','alert')->count() }}</div>
      <div class="stat-sub"><span class="down">Perlu perhatian</span></div>
    </div>
  </div>

  <!-- 2 COL LAYOUT -->
  <div class="two-col">

    <!-- NOTIF LIST -->
    <div class="table-card">
      <div class="table-card-header">
        <div class="table-title">
          📬 Inbox Notifikasi
          <span class="table-count-pill" id="unreadCount">{{ $notifications->where('is_read',false)->count() }} belum dibaca</span>
        </div>
        <button class="btn-read-all" id="markAllRead">✅ Tandai semua dibaca</button>
      </div>
      <div class="notif-list" id="notifList">
        @forelse($notifications as $notif)
        @php
          $typeIcon  = ['order'=>'📦','payment'=>'💰','alert'=>'🚨','system'=>'⚙️','driver'=>'🚚'][$notif->type ?? 'system'] ?? '🔔';
          $typeClass = ['order'=>'ni-order','payment'=>'ni-payment','alert'=>'ni-alert','system'=>'ni-system','driver'=>'ni-driver'][$notif->type ?? 'system'] ?? 'ni-system';
          $chipClass = ['order'=>'tc-order','payment'=>'tc-payment','alert'=>'tc-alert','system'=>'tc-system'][$notif->type ?? 'system'] ?? 'tc-system';
        @endphp
        <div class="notif-item {{ !$notif->is_read ? 'unread' : '' }}" data-id="{{ $notif->id }}">
          <div class="notif-icon {{ $typeClass }}">{{ $typeIcon }}</div>
          <div class="notif-body">
            <div class="notif-title">{{ $notif->title }}</div>
            <div class="notif-desc">{{ $notif->message }}</div>
            <div class="notif-time">
              <span class="type-chip {{ $chipClass }}">{{ ucfirst($notif->type ?? 'system') }}</span>
              {{-- ✅ FIX: Carbon::parse() agar aman meski created_at berupa string --}}
              &nbsp;{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}
            </div>
          </div>
          @if(!$notif->is_read)
          <div class="unread-dot"></div>
          @endif
        </div>
        @empty
        <div style="text-align:center;padding:60px 20px;color:var(--text-muted)">
          <div style="font-size:48px;margin-bottom:14px">🔕</div>
          <p style="font-size:14px">Tidak ada notifikasi.</p>
        </div>
        @endforelse
      </div>
    </div>

    <!-- BROADCAST FORM -->
    <div class="broadcast-card">
      <div class="broadcast-header">
        <div class="table-title">📣 Kirim Broadcast</div>
      </div>
      <div class="broadcast-body">
        <div class="form-group">
          <label class="form-label">Target Penerima</label>
          <select class="form-control" id="broadcastTarget">
            <option value="all">👥 Semua Pengguna</option>
            <option value="customer">🧑 Customer</option>
            <option value="driver">🚚 Driver</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Judul Notifikasi</label>
          <input type="text" class="form-control" id="broadcastTitle" placeholder="Contoh: Promo Hari Ini!">
        </div>
        <div class="form-group">
          <label class="form-label">Pesan</label>
          <textarea class="form-control" id="broadcastMsg" placeholder="Tulis pesan broadcast di sini..."></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Tipe</label>
          <select class="form-control" id="broadcastType">
            <option value="info">ℹ️ Informasi</option>
            <option value="promo">🎁 Promo</option>
            <option value="alert">🚨 Alert</option>
            <option value="system">⚙️ Sistem</option>
          </select>
        </div>
        <button class="btn-send" id="sendBroadcast">📣 Kirim Broadcast</button>
      </div>
    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

  // Mark all read
  document.getElementById('markAllRead').onclick = function() {
    axios.post('/admin/notifications/read-all')
      .then(() => {
        document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
        document.querySelectorAll('.unread-dot').forEach(el => el.remove());
        document.getElementById('unreadCount').textContent = '0 belum dibaca';
      })
      .catch(() => alert('Gagal menandai notifikasi'));
  };

  // Mark single read on click
  document.querySelectorAll('.notif-item').forEach(item => {
    item.onclick = function() {
      if(!this.classList.contains('unread')) return;
      const id = this.dataset.id;
      axios.patch(`/admin/notifications/${id}/read`)
        .then(() => {
          this.classList.remove('unread');
          const dot = this.querySelector('.unread-dot');
          if(dot) dot.remove();
          // ✅ Update counter unread
          const pill = document.getElementById('unreadCount');
          const current = parseInt(pill.textContent) || 0;
          const newCount = Math.max(0, current - 1);
          pill.textContent = newCount + ' belum dibaca';
        })
        .catch(() => console.error('Gagal menandai notifikasi'));
    };
  });

  // Send Broadcast
  document.getElementById('sendBroadcast').onclick = function() {
    const title  = document.getElementById('broadcastTitle').value.trim();
    const msg    = document.getElementById('broadcastMsg').value.trim();
    const target = document.getElementById('broadcastTarget').value;
    const type   = document.getElementById('broadcastType').value;

    if(!title || !msg) { alert('Judul dan pesan wajib diisi!'); return; }

    const btn = this;
    btn.disabled = true;
    btn.textContent = 'Mengirim...';

    axios.post('/admin/notifications/broadcast', { title, message: msg, target, type })
      .then(() => {
        alert('Broadcast berhasil dikirim!');
        document.getElementById('broadcastTitle').value = '';
        document.getElementById('broadcastMsg').value   = '';
      })
      .catch(() => alert('Gagal mengirim broadcast'))
      .finally(() => {
        btn.disabled = false;
        btn.textContent = '📣 Kirim Broadcast';
      });
  };
</script>

@endsection