{{-- ============================================================ --}}
{{-- FILE: resources/views/customer/notifikasi.blade.php         --}}
{{-- ============================================================ --}}
@extends('layouts.customer')
@section('page_title', 'Notifikasi')
@section('content')
<style>
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}
  .notif-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;max-width:680px;}
  .notif-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1.5px solid var(--border);background:var(--bg-base);}
  .notif-title-text{font-size:13.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .notif-count{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}
  .notif-item{display:flex;align-items:flex-start;gap:14px;padding:16px 20px;border-bottom:1px solid var(--border);transition:background .15s;}
  .notif-item:last-child{border-bottom:none;}
  .notif-item.unread{background:#F0FDF4;}
  .notif-item:hover{background:#F5FDF8;}
  .notif-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
  .ni-order  {background:#DCFCE7;} .ni-payment{background:#FFFBEB;}
  .ni-alert  {background:#FEF2F2;} .ni-system {background:#EFF6FF;} .ni-info{background:#F5F3FF;}
  .notif-body{flex:1;}
  .notif-msg-title{font-size:13.5px;font-weight:700;color:var(--text-main);margin-bottom:3px;}
  .notif-msg-desc{font-size:12.5px;color:var(--text-muted);line-height:1.5;}
  .notif-time{font-size:11px;color:var(--text-muted);margin-top:5px;}
  .unread-dot{width:8px;height:8px;border-radius:50%;background:var(--green-500);flex-shrink:0;margin-top:6px;}
  .empty-notif{text-align:center;padding:60px 20px;color:var(--text-muted);}
  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-header fade-in">
  <div><h1>🔔 Notifikasi</h1><p>Semua pemberitahuan untuk Anda</p></div>
</div>

<div class="notif-card fade-in">
  <div class="notif-card-header">
    <div class="notif-title-text">
      📬 Inbox
      <span class="notif-count">{{ $notifications->count() }} notifikasi</span>
    </div>
  </div>

  @forelse($notifications as $notif)
  @php
    $typeIcon  = ['order'=>'📦','payment'=>'💰','alert'=>'🚨','system'=>'⚙️','info'=>'ℹ️','promo'=>'🎁'][$notif->type ?? 'info'] ?? '🔔';
    $typeClass = ['order'=>'ni-order','payment'=>'ni-payment','alert'=>'ni-alert','system'=>'ni-system','info'=>'ni-info','promo'=>'ni-payment'][$notif->type ?? 'info'] ?? 'ni-info';
  @endphp
  <div class="notif-item {{ !$notif->is_read ? 'unread' : '' }}">
    <div class="notif-icon {{ $typeClass }}">{{ $typeIcon }}</div>
    <div class="notif-body">
      <div class="notif-msg-title">{{ $notif->title }}</div>
      <div class="notif-msg-desc">{{ $notif->message }}</div>
      <div class="notif-time">
        {{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}
      </div>
    </div>
    @if(!$notif->is_read)
      <div class="unread-dot"></div>
    @endif
  </div>
  @empty
  <div class="empty-notif">
    <div style="font-size:48px;margin-bottom:14px">🔕</div>
    <p style="font-size:14px;font-weight:600;color:var(--text-main);margin-bottom:4px">Tidak ada notifikasi</p>
    <p style="font-size:13px">Notifikasi tentang pesanan Anda akan muncul di sini.</p>
  </div>
  @endforelse
</div>

@endsection