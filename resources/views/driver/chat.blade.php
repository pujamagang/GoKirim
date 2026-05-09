@extends('layouts.driver')
@section('page_title', 'Chat dengan Customer')
@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap');

  .dc-root {
    font-family:'DM Sans',sans-serif;
    --dc-g50:#F0FDF4;--dc-g100:#DCFCE7;--dc-g200:#BBF7D0;--dc-g300:#86EFAC;
    --dc-g400:#4ADE80;--dc-g500:#22C55E;--dc-g600:#16A34A;--dc-g700:#15803D;--dc-g800:#166534;
    --dc-r50:#FEF2F2;--dc-r200:#FECACA;--dc-r600:#DC2626;
    --dc-o50:#FFF7ED;--dc-o200:#FED7AA;--dc-o600:#EA580C;--dc-o700:#C2410C;
    --dc-s50:#F8FAFC;--dc-s100:#F1F5F9;--dc-s200:#E2E8F0;--dc-s300:#CBD5E1;
    --dc-s400:#94A3B8;--dc-s500:#64748B;--dc-s700:#334155;--dc-s900:#0F172A;
    --dc-shadow:0 4px 20px rgba(0,0,0,.07),0 1px 4px rgba(0,0,0,.04);
  }

  /* ── HEADER ── */
  .dc-header {
    margin-bottom:14px; display:flex; align-items:center;
    justify-content:space-between; gap:12px; flex-wrap:wrap;
  }
  .dc-header-title { font-size:20px; font-weight:800; color:var(--dc-s900); letter-spacing:-.5px; }
  .dc-header-sub   { font-size:12.5px; color:var(--dc-s400); margin-top:3px; }

  .dc-toggle-btn {
    display:none; align-items:center; gap:6px;
    padding:8px 14px; border-radius:10px;
    background:var(--dc-g50); border:1.5px solid var(--dc-g200);
    color:var(--dc-g700); font-size:12.5px; font-weight:700;
    cursor:pointer; white-space:nowrap; flex-shrink:0;
    transition:background .15s; -webkit-tap-highlight-color:transparent;
  }
  .dc-toggle-btn:hover { background:var(--dc-g100); }

  /* ── LAYOUT ── */
  .dc-layout {
    display:grid; grid-template-columns:270px 1fr;
    background:#fff; border:1.5px solid var(--dc-s200);
    border-radius:14px; box-shadow:var(--dc-shadow);
    overflow:hidden; height:calc(100vh - 190px); min-height:480px;
    position:relative;
  }

  /* ── PANEL KIRI ── */
  .dc-panel-list {
    position:relative !important; width:auto !important; height:auto !important;
    top:auto !important; left:auto !important; bottom:auto !important;
    transform:none !important; z-index:auto !important;
    border-right:1.5px solid var(--dc-s200);
    display:flex; flex-direction:column;
    background:var(--dc-s50); overflow:hidden; min-width:0;
  }
  .dc-list-head {
    padding:14px 16px; border-bottom:1.5px solid var(--dc-s200);
    background:#fff; display:flex; align-items:center;
    justify-content:space-between; flex-shrink:0; gap:8px;
  }
  .dc-list-head-title { font-size:13px; font-weight:800; color:var(--dc-s700); }
  .dc-list-pill {
    font-size:11px; font-weight:700;
    background:var(--dc-g100); color:var(--dc-g700);
    padding:2px 9px; border-radius:100px; flex-shrink:0;
  }
  .dc-list-close {
    display:none; width:28px; height:28px; border-radius:50%;
    background:var(--dc-s100); border:none; cursor:pointer;
    font-size:14px; align-items:center; justify-content:center;
    color:var(--dc-s500); flex-shrink:0; -webkit-tap-highlight-color:transparent;
  }
  .dc-list-body { flex:1; overflow-y:auto; -webkit-overflow-scrolling:touch; }
  .dc-list-body::-webkit-scrollbar { width:3px; }
  .dc-list-body::-webkit-scrollbar-thumb { background:var(--dc-s200); border-radius:4px; }

  .dc-item {
    display:flex; align-items:center; gap:10px;
    padding:12px 14px; border-bottom:1px solid var(--dc-s100);
    cursor:pointer; transition:background .15s, border-left-color .15s;
    border-left:3px solid transparent; -webkit-tap-highlight-color:transparent;
  }
  .dc-item:hover     { background:var(--dc-g50); border-left-color:var(--dc-g300); }
  .dc-item.dc-active { background:var(--dc-g50); border-left-color:var(--dc-g500); }
  .dc-item.dc-dimmed { opacity:.55; }

  .dc-av {
    width:38px; height:38px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,var(--dc-g500),var(--dc-g800));
    display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:800; color:#fff;
  }
  .dc-item-info { flex:1; min-width:0; }
  .dc-item-name {
    font-size:13px; font-weight:700; color:var(--dc-s900); margin-bottom:2px;
    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
  }
  .dc-item-prev { font-size:11.5px; color:var(--dc-s400); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .dc-resi {
    font-size:10px; font-weight:700;
    background:var(--dc-g50); color:var(--dc-g700);
    padding:1px 7px; border-radius:100px;
    display:inline-block; margin-top:3px;
    font-family:'DM Mono',monospace; border:1px solid var(--dc-g200);
  }
  .dc-stag {
    font-size:10px; font-weight:700; padding:1px 7px; border-radius:100px;
    display:inline-block; margin-top:2px;
  }
  .dc-stag.selesai { background:var(--dc-s100); color:var(--dc-s500); }
  .dc-stag.batal   { background:var(--dc-r50);  color:var(--dc-r600); }

  .dc-item-meta { display:flex; flex-direction:column; align-items:flex-end; gap:4px; flex-shrink:0; }
  .dc-item-time { font-size:10.5px; color:var(--dc-s400); }
  .dc-badge {
    min-width:18px; height:18px; padding:0 5px; border-radius:9px;
    background:var(--dc-g500); color:#fff; font-size:10px; font-weight:700;
    display:flex; align-items:center; justify-content:center;
  }

  /* ── PANEL KANAN ── */
  .dc-panel-win { display:flex; flex-direction:column; overflow:hidden; min-width:0; }

  .dc-win-head {
    padding:12px 16px; border-bottom:1.5px solid var(--dc-s200);
    background:#fff; display:flex; align-items:center; gap:10px; flex-shrink:0;
  }
  .dc-back-btn {
    display:none; width:32px; height:32px; border-radius:8px;
    background:var(--dc-s100); border:none; cursor:pointer;
    font-size:18px; align-items:center; justify-content:center;
    color:var(--dc-s700); flex-shrink:0; -webkit-tap-highlight-color:transparent;
  }
  .dc-win-av {
    width:36px; height:36px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,var(--dc-g500),var(--dc-g800));
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:800; color:#fff;
  }
  .dc-win-name { font-size:13.5px; font-weight:800; color:var(--dc-s900); }
  .dc-win-sub  { font-size:11px; color:var(--dc-s400); margin-top:1px; }
  .dc-win-pill {
    margin-left:auto; font-size:11px; font-weight:700;
    padding:4px 10px; border-radius:100px;
    background:var(--dc-g50); color:var(--dc-g700);
    border:1.5px solid var(--dc-g200);
    display:flex; align-items:center; gap:5px;
    flex-shrink:0; white-space:nowrap;
  }
  .dc-win-pill.selesai { background:var(--dc-s100); color:var(--dc-s500); border-color:var(--dc-s200); }
  .dc-win-pill.batal   { background:var(--dc-r50);  color:var(--dc-r600); border-color:var(--dc-r200); }
  .dc-pdot {
    width:7px; height:7px; border-radius:50%;
    background:var(--dc-g500); animation:dc-pulse 2.5s infinite;
  }

  /* MESSAGES */
  .dc-msgs {
    flex:1; overflow-y:auto; -webkit-overflow-scrolling:touch;
    padding:16px; display:flex; flex-direction:column; gap:12px; background:#FAFFFE;
  }
  .dc-msgs::-webkit-scrollbar { width:3px; }
  .dc-msgs::-webkit-scrollbar-thumb { background:var(--dc-s200); border-radius:4px; }

  .dc-date-sep {
    display:flex; align-items:center; gap:10px;
    font-size:11px; font-weight:600; color:var(--dc-s400); margin:4px 0;
  }
  .dc-date-sep::before,.dc-date-sep::after { content:''; flex:1; height:1px; background:var(--dc-s200); }

  .dc-msg { max-width:78%; display:flex; flex-direction:column; animation:dc-msg-in .22s ease both; }
  .dc-msg.me    { align-self:flex-end; align-items:flex-end; }
  .dc-msg.other { align-self:flex-start; align-items:flex-start; }
  .dc-msg-who { font-size:10.5px; font-weight:700; margin-bottom:4px; padding:0 4px; }
  .dc-msg.me    .dc-msg-who { color:var(--dc-g600); }
  .dc-msg.other .dc-msg-who { color:var(--dc-s400); }

  .dc-bubble { padding:10px 13px; border-radius:14px; font-size:13.5px; line-height:1.6; word-break:break-word; }
  .dc-msg.me    .dc-bubble {
    background:linear-gradient(135deg,var(--dc-g500),var(--dc-g700));
    color:#fff; border-bottom-right-radius:4px; box-shadow:0 2px 8px rgba(22,163,74,.2);
  }
  .dc-msg.other .dc-bubble {
    background:#fff; color:var(--dc-s900);
    border:1.5px solid var(--dc-s200); border-bottom-left-radius:4px;
    box-shadow:0 1px 3px rgba(0,0,0,.06);
  }
  .dc-bubble.auto {
    background:linear-gradient(135deg,var(--dc-g50),var(--dc-g100));
    border:1.5px solid var(--dc-g200); color:var(--dc-g800); border-radius:12px;
  }
  .dc-msg-meta { font-size:10.5px; color:var(--dc-s400); margin-top:4px; padding:0 4px; display:flex; align-items:center; gap:4px; }
  .dc-msg.me .dc-msg-meta { color:rgba(255,255,255,.6); }

  /* CLOSED BAR */
  .dc-closed-bar {
    flex-shrink:0; padding:13px 16px;
    border-top:1.5px solid var(--dc-s200);
    background:var(--dc-s50);
    display:flex; align-items:flex-start; gap:12px;
  }
  .dc-closed-icon  { font-size:20px; flex-shrink:0; margin-top:1px; }
  .dc-closed-body  { flex:1; min-width:0; }
  .dc-closed-title { font-size:13px; font-weight:700; color:var(--dc-s700); }
  .dc-closed-sub   { font-size:11.5px; color:var(--dc-s400); margin-top:2px; }

  /* Countdown row */
  .dc-expiry-row {
    display:flex; align-items:center; gap:7px;
    margin-top:8px; padding:7px 10px;
    background:var(--dc-o50); border:1.5px solid var(--dc-o200);
    border-radius:8px; font-size:11.5px; color:var(--dc-o700); font-weight:600;
  }
  .dc-expiry-row.expired {
    background:var(--dc-s100); border-color:var(--dc-s200); color:var(--dc-s500);
  }
  .dc-expiry-icon  { font-size:14px; flex-shrink:0; }
  .dc-expiry-label { flex:1; }
  .dc-expiry-time  { font-weight:800; font-family:'DM Mono',monospace; font-size:12px; }

  /* Ended notice (di dalam bubble area) */
  .dc-ended {
    flex-shrink:0; margin:0 0 6px;
    background:var(--dc-g50); border:1.5px solid var(--dc-g200);
    border-radius:10px; padding:11px 14px;
    display:flex; align-items:center; gap:10px;
    font-size:12.5px; color:var(--dc-g700); font-weight:600;
  }

  /* Deleted notice */
  .dc-deleted-notice {
    flex:1; display:flex; flex-direction:column;
    align-items:center; justify-content:center;
    gap:10px; padding:40px; text-align:center;
  }
  .dc-deleted-notice .ico { font-size:44px; opacity:.5; }
  .dc-deleted-notice .ttl { font-size:14px; font-weight:800; color:var(--dc-s500); }
  .dc-deleted-notice .sub { font-size:12.5px; color:var(--dc-s400); }

  /* QUICK REPLIES */
  .dc-qr {
    padding:8px 14px 2px; display:flex; gap:6px;
    background:#fff; border-top:1px solid var(--dc-s100); flex-shrink:0;
    overflow-x:auto; -webkit-overflow-scrolling:touch; flex-wrap:nowrap;
  }
  .dc-qr::-webkit-scrollbar { display:none; }
  .dc-qr-chip {
    font-size:11.5px; font-weight:600; padding:5px 12px;
    border-radius:100px; background:var(--dc-s50);
    border:1.5px solid var(--dc-s200); color:var(--dc-s500);
    cursor:pointer; transition:all .15s; white-space:nowrap; flex-shrink:0;
    -webkit-tap-highlight-color:transparent;
  }
  .dc-qr-chip:hover { background:var(--dc-g50); border-color:var(--dc-g400); color:var(--dc-g700); }

  /* INPUT AREA */
  .dc-input-area {
    padding:10px 14px; border-top:1.5px solid var(--dc-s200);
    display:flex; gap:8px; background:#fff; align-items:flex-end; flex-shrink:0;
  }
  .dc-input-wrap { flex:1; min-width:0; }
  .dc-textarea {
    width:100%; background:var(--dc-s50); border:1.5px solid var(--dc-s200);
    border-radius:11px; padding:9px 13px;
    font-family:'DM Sans',sans-serif; font-size:13.5px; color:var(--dc-s900);
    outline:none; resize:none; line-height:1.5; max-height:100px;
    overflow-y:auto; display:block; transition:border-color .2s, box-shadow .2s;
    -webkit-appearance:none;
  }
  .dc-textarea:focus { border-color:var(--dc-g500); box-shadow:0 0 0 3px rgba(34,197,94,.11); background:#fff; }
  .dc-textarea::placeholder { color:var(--dc-s400); }

  .dc-btn-send {
    padding:9px 16px; border-radius:11px; border:none; flex-shrink:0;
    background:linear-gradient(135deg,var(--dc-g500),var(--dc-g700));
    color:#fff; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:700;
    cursor:pointer; transition:opacity .2s, transform .15s;
    box-shadow:0 2px 10px rgba(22,163,74,.26);
    display:flex; align-items:center; gap:5px; white-space:nowrap;
    -webkit-tap-highlight-color:transparent;
  }
  .dc-btn-send:hover   { opacity:.91; transform:translateY(-1px); }
  .dc-btn-send:active  { transform:translateY(0); }
  .dc-btn-send:disabled { opacity:.4; cursor:not-allowed; transform:none; box-shadow:none; }
  .dc-spin {
    width:13px; height:13px; border-radius:50%;
    border:2px solid rgba(255,255,255,.3); border-top-color:#fff;
    animation:dc-spin-a .65s linear infinite; display:none;
  }

  /* EMPTY STATE */
  .dc-empty {
    flex:1; display:flex; flex-direction:column;
    align-items:center; justify-content:center;
    gap:12px; color:var(--dc-s400); text-align:center; padding:40px;
  }
  .dc-empty-icon  { font-size:52px; animation:dc-float 3s ease-in-out infinite; }
  .dc-empty-title { font-size:15px; font-weight:800; color:var(--dc-s700); }
  .dc-empty-sub   { font-size:13px; }

  .dc-no-orders { padding:40px 20px; text-align:center; }
  .dc-no-orders .ico { font-size:40px; margin-bottom:10px; }
  .dc-no-orders .ttl { font-size:13.5px; font-weight:800; color:var(--dc-s700); margin-bottom:4px; }
  .dc-no-orders .sub { font-size:12px; color:var(--dc-s400); }

  /* OVERLAY */
  .dc-list-overlay {
    display:none; position:absolute; inset:0;
    background:rgba(0,0,0,.35); z-index:49;
    backdrop-filter:blur(1px); -webkit-backdrop-filter:blur(1px);
  }
  .dc-list-overlay.active { display:block; }

  /* ANIMATIONS */
  @keyframes dc-pulse   { 0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.4)} 50%{box-shadow:0 0 0 5px rgba(34,197,94,0)} }
  @keyframes dc-float   { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-7px)} }
  @keyframes dc-msg-in  { from{opacity:0;transform:translateY(7px) scale(.97)} to{opacity:1;transform:none} }
  @keyframes dc-spin-a  { to{transform:rotate(360deg)} }

  /* ── TABLET ── */
  @media (max-width:900px) {
    .dc-layout { grid-template-columns:220px 1fr; height:calc(100vh - 175px); }
  }

  /* ── MOBILE ── */
  @media (max-width:640px) {
    .dc-header-title { font-size:18px; }
    .dc-toggle-btn  { display:flex; }
    .dc-layout {
      grid-template-columns:1fr;
      height:calc(100vh - 168px);
      min-height:400px;
      border-radius:12px;
    }
    .dc-panel-list {
      position:absolute !important;
      top:0 !important; left:0 !important;
      width:min(280px, 88vw) !important;
      height:100% !important;
      z-index:50 !important;
      transform:translateX(-110%) !important;
      transition:transform .28s cubic-bezier(.4,0,.2,1) !important;
      box-shadow:none;
    }
    .dc-panel-list.open {
      transform:translateX(0) !important;
      box-shadow:4px 0 24px rgba(0,0,0,.15) !important;
    }
    .dc-list-close { display:flex; }
    .dc-back-btn   { display:flex; }
    .dc-panel-win  { grid-column:1; }
    .dc-msg      { max-width:88%; }
    .dc-bubble   { font-size:13px; padding:9px 12px; }
    .dc-textarea { font-size:13px; }
    .dc-win-pill { padding:3px 8px; font-size:10.5px; }
  }

  /* ── SMALL PHONE ── */
  @media (max-width:400px) {
    .dc-win-sub  { display:none; }
    .dc-win-pill { display:none; }
    .dc-input-area { padding:8px 10px; gap:6px; }
    .dc-btn-send   { padding:9px 12px; font-size:12px; }
  }
</style>

<div class="dc-root">

  <div class="dc-header">
    <div>
      <div class="dc-header-title">💬 Chat dengan Customer</div>
      <div class="dc-header-sub">Komunikasi langsung dengan customer Anda</div>
    </div>
    <button class="dc-toggle-btn" onclick="dcOpenList()">
      💬 Percakapan ({{ $activeOrders->count() }})
    </button>
  </div>

  <div class="dc-layout" id="dcLayout">

    <div class="dc-list-overlay" id="dcOverlay" onclick="dcCloseList()"></div>

    {{-- ── PANEL KIRI ── --}}
    <div class="dc-panel-list" id="dcPanelList">
      <div class="dc-list-head">
        <span class="dc-list-head-title">Percakapan</span>
        <span class="dc-list-pill">{{ $activeOrders->count() }}</span>
        <button class="dc-list-close" onclick="dcCloseList()">✕</button>
      </div>
      <div class="dc-list-body">
        @forelse($activeOrders as $order)
          @php
            $custName = $order->user->name ?? 'Customer';
            $isClosed = in_array($order->status, ['selesai','batal']);
            $unread   = \App\Models\Message::where('order_id', $order->id)
                          ->where('sender_id', '!=', auth()->id())
                          ->where('is_read', false)->count();
            $lastMsg  = \App\Models\Message::where('order_id', $order->id)
                          ->notExpired()->latest()->first();
          @endphp
          <div class="dc-item {{ $loop->first ? 'dc-active' : '' }} {{ $isClosed ? 'dc-dimmed' : '' }}"
               id="dcItem{{ $order->id }}"
               onclick="dcLoad({{ $order->id }}, @json($custName), @json($order->resi), @json($order->status), this)">
            <div class="dc-av">{{ strtoupper(substr($custName, 0, 1)) }}</div>
            <div class="dc-item-info">
              <div class="dc-item-name">{{ $custName }}</div>
              <div class="dc-item-prev" id="dcPrev{{ $order->id }}">
                {{ $lastMsg ? Str::limit($lastMsg->message, 32) : 'Belum ada pesan' }}
              </div>
              <div style="display:flex;gap:4px;flex-wrap:wrap;align-items:center;margin-top:3px">
                <span class="dc-resi">{{ $order->resi }}</span>
                @if($order->status==='selesai') <span class="dc-stag selesai">✅ Selesai</span>
                @elseif($order->status==='batal') <span class="dc-stag batal">❌ Batal</span>
                @endif
              </div>
            </div>
            <div class="dc-item-meta">
              <span class="dc-item-time" id="dcTime{{ $order->id }}">
                {{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}
              </span>
              <span class="dc-badge" id="dcBadge{{ $order->id }}"
                    style="{{ $unread > 0 ? '' : 'display:none' }}">
                {{ $unread > 0 ? $unread : '' }}
              </span>
            </div>
          </div>
        @empty
          <div class="dc-no-orders">
            <div class="ico">💬</div>
            <div class="ttl">Tidak ada order aktif</div>
            <div class="sub">Order aktif akan muncul di sini</div>
          </div>
        @endforelse
      </div>
    </div>

    {{-- ── PANEL KANAN ── --}}
    <div class="dc-panel-win" id="dcWin">
      <div class="dc-empty">
        <div class="dc-empty-icon">💬</div>
        <div class="dc-empty-title">Pilih percakapan</div>
        <div class="dc-empty-sub">Klik order di sebelah kiri untuk mulai chat</div>
      </div>
    </div>

  </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

const DC_MY_ID = {{ auth()->id() }};
const DC_CLOSED = ['selesai','batal'];
const DC_QR = [
  '🚚 Saya segera menuju lokasi Anda',
  '📍 Saya sudah tiba di lokasi',
  '✅ Pengiriman selesai, terima kasih!',
  '⏳ Mohon tunggu sebentar ya',
  '❓ Ada yang bisa saya bantu?',
  '🛣️ Dalam perjalanan, estimasi 10 menit',
];

let dcId=null, dcStatus=null, dcExpiresAt=null;
let dcPollMsg=null, dcPollStat=null, dcCountdownTimer=null;
let dcLastCnt=0, dcSending=false;

/* ─────────────────────────────────────────────
   DRAWER (mobile)
───────────────────────────────────────────── */
function dcOpenList() {
  document.getElementById('dcPanelList').classList.add('open');
  document.getElementById('dcOverlay').classList.add('active');
}
function dcCloseList() {
  document.getElementById('dcPanelList').classList.remove('open');
  document.getElementById('dcOverlay').classList.remove('active');
}

/* ─────────────────────────────────────────────
   LOAD percakapan
───────────────────────────────────────────── */
function dcLoad(id, custName, resi, status, el) {
  if (dcId === id) { dcCloseList(); return; }
  dcId=id; dcStatus=status; dcExpiresAt=null; dcLastCnt=0;

  document.querySelectorAll('.dc-item').forEach(e => e.classList.remove('dc-active'));
  el.classList.add('dc-active');

  const b = document.getElementById('dcBadge'+id);
  if (b) { b.style.display='none'; b.textContent=''; }

  dcRender(custName, resi, status);
  dcFetch();
  dcClearAll();

  dcPollMsg  = setInterval(dcFetch, 3500);
  dcPollStat = setInterval(dcSync, 5000);

  dcCloseList();
}

/* ─────────────────────────────────────────────
   RENDER window kanan
───────────────────────────────────────────── */
function dcRender(custName, resi, status) {
  const closed = DC_CLOSED.includes(status);
  let pillHtml = '';
  if      (status === 'selesai') pillHtml = `<span class="dc-win-pill selesai">✅ Selesai</span>`;
  else if (status === 'batal')   pillHtml = `<span class="dc-win-pill batal">❌ Batal</span>`;
  else pillHtml = `<span class="dc-win-pill"><span class="dc-pdot"></span>Online</span>`;

  document.getElementById('dcWin').innerHTML = `
    <div class="dc-win-head">
      <button class="dc-back-btn" onclick="dcOpenList()">‹</button>
      <div class="dc-win-av">${dcEsc(custName.charAt(0).toUpperCase())}</div>
      <div style="min-width:0;flex:1">
        <div class="dc-win-name">👤 ${dcEsc(custName)}</div>
        <div class="dc-win-sub">Resi: <span style="font-family:'DM Mono',monospace">${dcEsc(resi)}</span></div>
      </div>
      ${pillHtml}
    </div>
    <div class="dc-msgs" id="dcMsgs"></div>
    <div id="dcBot"></div>`;

  dcBot(status);
}

/* Bottom bar */
function dcBot(status) {
  const z = document.getElementById('dcBot'); if (!z) return;
  const closed = DC_CLOSED.includes(status);

  if (closed) {
    const ok = status === 'selesai';
    z.innerHTML = `
      <div class="dc-closed-bar">
        <div class="dc-closed-icon">${ok?'🔒':'🚫'}</div>
        <div class="dc-closed-body">
          <div class="dc-closed-title">${ok?'Percakapan telah berakhir':'Order telah dibatalkan'}</div>
          <div class="dc-closed-sub">${ok?'Order selesai. Riwayat tersedia selama 24 jam.':'Order dibatalkan. Riwayat tersedia selama 24 jam.'}</div>
          <div id="dcExpiryRow"></div>
        </div>
      </div>`;
    if (dcExpiresAt) dcRenderCountdown(dcExpiresAt);
    return;
  }

  z.innerHTML = `
    <div class="dc-qr" id="dcQr"></div>
    <div class="dc-input-area">
      <div class="dc-input-wrap">
        <textarea class="dc-textarea" id="dcIn" rows="1"
          placeholder="Ketik pesan ke customer…"
          onkeydown="dcKey(event)" oninput="dcResize(this)"></textarea>
      </div>
      <button class="dc-btn-send" id="dcBtn" onclick="dcSend()">
        <span class="dc-spin" id="dcSpin"></span>
        <span id="dcLbl">Kirim ➤</span>
      </button>
    </div>`;

  const qr = document.getElementById('dcQr');
  DC_QR.forEach(t => {
    const c = document.createElement('span');
    c.className='dc-qr-chip'; c.textContent=t;
    c.onclick=()=>dcFill(t); qr.appendChild(c);
  });
  setTimeout(()=>{ const i=document.getElementById('dcIn'); if(i) i.focus(); },100);
}

/* ─────────────────────────────────────────────
   COUNTDOWN 24 JAM
───────────────────────────────────────────── */
function dcRenderCountdown(expiresAtStr) {
  if (dcCountdownTimer) { clearInterval(dcCountdownTimer); dcCountdownTimer=null; }
  const expiresAt = new Date(expiresAtStr);

  function updateRow() {
    const row = document.getElementById('dcExpiryRow'); if (!row) return;
    const diff = expiresAt - new Date();
    if (diff <= 0) {
      row.innerHTML = `
        <div class="dc-expiry-row expired">
          <span class="dc-expiry-icon">🗑️</span>
          <span class="dc-expiry-label">Riwayat chat telah dihapus secara otomatis.</span>
        </div>`;
      if (dcCountdownTimer) { clearInterval(dcCountdownTimer); dcCountdownTimer=null; }
      const msgs = document.getElementById('dcMsgs');
      if (msgs) msgs.innerHTML = `
        <div class="dc-deleted-notice">
          <div class="ico">🗑️</div>
          <div class="ttl">Riwayat chat telah dihapus</div>
          <div class="sub">Pesan otomatis dihapus setelah 24 jam order selesai/dibatalkan.</div>
        </div>`;
      return;
    }
    const totalSec = Math.floor(diff / 1000);
    const h = Math.floor(totalSec / 3600);
    const m = Math.floor((totalSec % 3600) / 60);
    const s = totalSec % 60;
    const timeStr = h > 0
      ? `${h}j ${String(m).padStart(2,'0')}m ${String(s).padStart(2,'0')}d`
      : `${String(m).padStart(2,'0')}m ${String(s).padStart(2,'0')}d`;
    row.innerHTML = `
      <div class="dc-expiry-row">
        <span class="dc-expiry-icon">⏳</span>
        <span class="dc-expiry-label">Riwayat dihapus dalam</span>
        <span class="dc-expiry-time">${timeStr}</span>
      </div>`;
  }

  updateRow();
  dcCountdownTimer = setInterval(updateRow, 1000);
}

/* ─────────────────────────────────────────────
   SYNC STATUS (untuk driver: ambil expires_at)
───────────────────────────────────────────── */
function dcSync() {
  if (!dcId) return;
  // Driver menggunakan endpoint customer status untuk sync
  // Jika ada endpoint khusus driver, ganti URL di sini
  axios.get(`/driver/orders/${dcId}/status`).then(r => {
    const { status, expires_at } = r.data;

    if (expires_at && !dcExpiresAt) {
      dcExpiresAt = expires_at;
      const row = document.getElementById('dcExpiryRow');
      if (row) dcRenderCountdown(expires_at);
    }

    if (status === dcStatus) return;
    dcStatus = status;

    // Re-render header pill
    const closed = DC_CLOSED.includes(status);
    let pillHtml = '';
    if      (status === 'selesai') pillHtml = `<span class="dc-win-pill selesai">✅ Selesai</span>`;
    else if (status === 'batal')   pillHtml = `<span class="dc-win-pill batal">❌ Batal</span>`;
    else pillHtml = `<span class="dc-win-pill"><span class="dc-pdot"></span>Online</span>`;

    const pillEl = document.querySelector('.dc-win-head .dc-win-pill, .dc-win-head [class*="dc-win-pill"]');
    if (pillEl) pillEl.outerHTML = pillHtml;

    dcBot(status);

    const it = document.getElementById('dcItem'+dcId);
    if (it && closed) it.classList.add('dc-dimmed');

    if (closed && dcPollMsg) { clearInterval(dcPollMsg); dcPollMsg=null; }
  }).catch(()=>{});
}

/* ─────────────────────────────────────────────
   FETCH pesan
───────────────────────────────────────────── */
function dcFetch() {
  if (!dcId) return;
  axios.get(`/driver/orders/${dcId}/messages`).then(r => {
    const msgs = r.data;
    const c = document.getElementById('dcMsgs'); if (!c) return;

    if (msgs.length > 0) {
      const last = msgs[msgs.length-1];
      const p = document.getElementById('dcPrev'+dcId);
      const t = document.getElementById('dcTime'+dcId);
      if (p) p.textContent = last.message.substring(0,32)+(last.message.length>32?'…':'');
      if (t) t.textContent = dcTime(last.created_at);
    }

    if (msgs.length === dcLastCnt) return;
    dcLastCnt = msgs.length;

    const atBot = c.scrollHeight - c.scrollTop - c.clientHeight < 100;

    // Jika pesan kosong dan order closed → tampil deleted notice
    if (msgs.length === 0 && DC_CLOSED.includes(dcStatus)) {
      c.innerHTML = `
        <div class="dc-deleted-notice">
          <div class="ico">🗑️</div>
          <div class="ttl">Riwayat chat telah dihapus</div>
          <div class="sub">Pesan otomatis dihapus setelah 24 jam order selesai/dibatalkan.</div>
        </div>`;
      return;
    }

    let html='', lastDate='';
    msgs.forEach((m, i) => {
      const isMe = m.sender_id == DC_MY_ID;
      const d = new Date(m.created_at).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
      if (d !== lastDate) { html += `<div class="dc-date-sep">${d}</div>`; lastDate=d; }
      const isAuto = isMe && i===0 && m.message.includes('Halo!');
      html += `
        <div class="dc-msg ${isMe?'me':'other'}">
          <div class="dc-msg-who">${isMe?'🚚 Saya':'👤 Customer'}</div>
          <div class="dc-bubble ${isAuto?'auto':''}">${dcEsc(m.message).replace(/\n/g,'<br>')}</div>
          <div class="dc-msg-meta">${dcTime(m.created_at)}</div>
        </div>`;
    });

    if (DC_CLOSED.includes(dcStatus) && msgs.length > 0) {
      const ok = dcStatus === 'selesai';
      html += `<div class="dc-ended">🔒 <span>${ok
        ? 'Percakapan berakhir — order telah selesai. Riwayat tersedia selama 24 jam.'
        : 'Percakapan berakhir — order dibatalkan. Riwayat tersedia selama 24 jam.'}</span></div>`;
    }

    c.innerHTML = html;
    if (atBot) c.scrollTop = c.scrollHeight;
  }).catch(e => console.error('[dc-chat]', e));
}

/* ─────────────────────────────────────────────
   KIRIM pesan
───────────────────────────────────────────── */
function dcSend() {
  if (DC_CLOSED.includes(dcStatus) || dcSending) return;
  const i=document.getElementById('dcIn'),b=document.getElementById('dcBtn'),
        s=document.getElementById('dcSpin'),l=document.getElementById('dcLbl');
  if (!i || !i.value.trim() || !dcId) return;

  const txt=i.value.trim(); i.value=''; dcResize(i);
  dcSending=true;
  if(b) b.disabled=true; if(s) s.style.display='block'; if(l) l.style.display='none';

  axios.post('/driver/orders/message', { order_id:dcId, message:txt })
    .then(()=>dcFetch())
    .catch(e=>{ i.value=txt; alert(e.response?.data?.message||'Gagal mengirim pesan.'); })
    .finally(()=>{
      dcSending=false;
      if(b) b.disabled=false; if(s) s.style.display='none';
      if(l) l.style.display='inline'; if(i) i.focus();
    });
}
function dcFill(t) {
  const i=document.getElementById('dcIn');
  if(i){i.value=t;dcResize(i);} dcSend();
}
function dcKey(e)   { if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();dcSend();} }
function dcResize(el){ el.style.height='auto'; el.style.height=Math.min(el.scrollHeight,100)+'px'; }
function dcEsc(s)   { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function dcTime(iso) { return new Date(iso).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}); }
function dcClearAll() {
  if(dcPollMsg)       { clearInterval(dcPollMsg);       dcPollMsg=null; }
  if(dcPollStat)      { clearInterval(dcPollStat);      dcPollStat=null; }
  if(dcCountdownTimer){ clearInterval(dcCountdownTimer); dcCountdownTimer=null; }
}

/* ── Auto-load pertama ── */
@if($activeOrders->count() > 0)
(function () {
  @php $f = $activeOrders->first(); $fn = $f->user->name ?? 'Customer'; @endphp
  dcLoad(
    {{ $f->id }},
    @json($fn),
    @json($f->resi),
    @json($f->status),
    document.getElementById('dcItem{{ $f->id }}')
  );
})();
@endif
</script>
@endsection
@endsection