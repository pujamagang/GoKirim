@extends('layouts.customer')
@section('page_title', 'Chat dengan Driver')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap');

  .ch-root {
    font-family: 'DM Sans', sans-serif;
    --ch-g50:#F0FDF4;--ch-g100:#DCFCE7;--ch-g200:#BBF7D0;--ch-g300:#86EFAC;
    --ch-g400:#4ADE80;--ch-g500:#22C55E;--ch-g600:#16A34A;--ch-g700:#15803D;--ch-g800:#166534;
    --ch-r50:#FEF2F2;--ch-r200:#FECACA;--ch-r600:#DC2626;
    --ch-y50:#FFFBEB;--ch-y200:#FDE68A;--ch-y800:#92400E;
    --ch-o50:#FFF7ED;--ch-o200:#FED7AA;--ch-o600:#EA580C;--ch-o700:#C2410C;
    --ch-s50:#F8FAFC;--ch-s100:#F1F5F9;--ch-s200:#E2E8F0;--ch-s300:#CBD5E1;
    --ch-s400:#94A3B8;--ch-s500:#64748B;--ch-s700:#334155;--ch-s900:#0F172A;
    --ch-shadow:0 4px 20px rgba(0,0,0,.07),0 1px 4px rgba(0,0,0,.04);
  }
  .ch-header { margin-bottom:14px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
  .ch-header-title { font-size:20px; font-weight:800; color:var(--ch-s900); letter-spacing:-.5px; }
  .ch-header-sub   { font-size:12.5px; color:var(--ch-s400); margin-top:3px; }
  .ch-toggle-btn {
    display:none; align-items:center; gap:6px; padding:8px 14px; border-radius:10px;
    background:var(--ch-g50); border:1.5px solid var(--ch-g200); color:var(--ch-g700);
    font-size:12.5px; font-weight:700; cursor:pointer; white-space:nowrap; flex-shrink:0;
    transition:background .15s; -webkit-tap-highlight-color:transparent;
  }
  .ch-toggle-btn:hover { background:var(--ch-g100); }
  .ch-layout {
    display:grid; grid-template-columns:285px 1fr; background:#fff;
    border:1.5px solid var(--ch-s200); border-radius:14px; box-shadow:var(--ch-shadow);
    overflow:hidden; height:calc(100vh - 190px); min-height:480px; position:relative;
  }
  .ch-panel-list {
    position:relative !important; width:auto !important; height:auto !important;
    top:auto !important; left:auto !important; bottom:auto !important;
    transform:none !important; z-index:auto !important;
    border-right:1.5px solid var(--ch-s200); display:flex; flex-direction:column;
    background:var(--ch-s50); overflow:hidden; min-width:0;
  }
  .ch-list-head {
    padding:14px 16px; border-bottom:1.5px solid var(--ch-s200); background:#fff;
    display:flex; align-items:center; justify-content:space-between; flex-shrink:0; gap:8px;
  }
  .ch-list-head-title { font-size:13px; font-weight:800; color:var(--ch-s700); }
  .ch-list-pill { font-size:11px; font-weight:700; background:var(--ch-g100); color:var(--ch-g700); padding:2px 9px; border-radius:100px; flex-shrink:0; }
  .ch-list-close {
    display:none; width:28px; height:28px; border-radius:50%; background:var(--ch-s100);
    border:none; cursor:pointer; font-size:14px; align-items:center; justify-content:center;
    color:var(--ch-s500); flex-shrink:0; -webkit-tap-highlight-color:transparent;
  }
  .ch-list-body { flex:1; overflow-y:auto; -webkit-overflow-scrolling:touch; }
  .ch-list-body::-webkit-scrollbar { width:3px; }
  .ch-list-body::-webkit-scrollbar-thumb { background:var(--ch-s200); border-radius:4px; }
  .ch-item {
    display:flex; align-items:center; gap:10px; padding:12px 14px;
    border-bottom:1px solid var(--ch-s100); cursor:pointer;
    transition:background .15s, border-left-color .15s;
    border-left:3px solid transparent; -webkit-tap-highlight-color:transparent;
  }
  .ch-item:hover     { background:var(--ch-g50); border-left-color:var(--ch-g300); }
  .ch-item.ch-active { background:var(--ch-g50); border-left-color:var(--ch-g500); }
  .ch-item.ch-dimmed { opacity:.55; }
  .ch-av {
    width:40px; height:40px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,var(--ch-g500),var(--ch-g800));
    display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:800; color:#fff; position:relative;
  }
  .ch-av.ch-gray { background:linear-gradient(135deg,var(--ch-s300),var(--ch-s400)); }
  .ch-online-dot {
    position:absolute; bottom:1px; right:1px; width:10px; height:10px;
    border-radius:50%; background:#22C55E; border:2px solid #fff; animation:ch-pulse 2.5s infinite;
  }
  .ch-item-info { flex:1; min-width:0; }
  .ch-item-name { font-size:13px; font-weight:700; color:var(--ch-s900); margin-bottom:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .ch-item-prev { font-size:11.5px; color:var(--ch-s400); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .ch-item-meta { display:flex; flex-direction:column; align-items:flex-end; gap:4px; flex-shrink:0; }
  .ch-item-time { font-size:10.5px; color:var(--ch-s400); }
  .ch-badge {
    min-width:18px; height:18px; padding:0 5px; border-radius:9px;
    background:var(--ch-g500); color:#fff; font-size:10px; font-weight:700;
    display:flex; align-items:center; justify-content:center;
  }
  .ch-resi {
    font-size:10px; font-weight:700; background:var(--ch-g50); color:var(--ch-g700);
    padding:1px 7px; border-radius:100px; display:inline-block; margin-top:3px;
    font-family:'DM Mono',monospace; border:1px solid var(--ch-g200);
  }
  .ch-stag { font-size:10px; font-weight:700; padding:1px 7px; border-radius:100px; display:inline-block; margin-top:2px; }
  .ch-stag.selesai { background:var(--ch-s100); color:var(--ch-s500); }
  .ch-stag.batal   { background:var(--ch-r50);  color:var(--ch-r600); }
  .ch-panel-win { display:flex; flex-direction:column; overflow:hidden; min-width:0; }
  .ch-win-head {
    padding:12px 16px; border-bottom:1.5px solid var(--ch-s200); background:#fff;
    display:flex; align-items:center; gap:10px; flex-shrink:0;
  }
  .ch-back-btn {
    display:none; width:32px; height:32px; border-radius:8px; background:var(--ch-s100);
    border:none; cursor:pointer; font-size:18px; align-items:center; justify-content:center;
    color:var(--ch-s700); flex-shrink:0; -webkit-tap-highlight-color:transparent;
  }
  .ch-win-av {
    width:36px; height:36px; border-radius:50%; flex-shrink:0;
    background:linear-gradient(135deg,var(--ch-g500),var(--ch-g800));
    display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:800; color:#fff;
  }
  .ch-win-av.ch-gray { background:linear-gradient(135deg,var(--ch-s300),var(--ch-s400)); }
  .ch-win-name { font-size:13.5px; font-weight:800; color:var(--ch-s900); }
  .ch-win-sub  { font-size:11px; color:var(--ch-s400); margin-top:1px; }
  .ch-status-pill {
    margin-left:auto; font-size:11px; font-weight:700; padding:4px 10px; border-radius:100px;
    display:flex; align-items:center; gap:5px; flex-shrink:0; white-space:nowrap;
  }
  .ch-status-pill.aktif   { background:var(--ch-g50);  color:var(--ch-g700); border:1.5px solid var(--ch-g200); }
  .ch-status-pill.selesai { background:var(--ch-s100); color:var(--ch-s500); border:1.5px solid var(--ch-s200); }
  .ch-status-pill.batal   { background:var(--ch-r50);  color:var(--ch-r600); border:1.5px solid var(--ch-r200); }
  .ch-status-pill.pending { background:var(--ch-y50);  color:var(--ch-y800); border:1.5px solid var(--ch-y200); }
  .ch-pdot { width:7px; height:7px; border-radius:50%; background:#22C55E; animation:ch-pulse 2.5s infinite; }
  .ch-msgs {
    flex:1; overflow-y:auto; -webkit-overflow-scrolling:touch;
    padding:16px; display:flex; flex-direction:column; gap:12px; background:#FAFFFE;
  }
  .ch-msgs::-webkit-scrollbar { width:3px; }
  .ch-msgs::-webkit-scrollbar-thumb { background:var(--ch-s200); border-radius:4px; }
  .ch-date-sep { display:flex; align-items:center; gap:10px; font-size:11px; font-weight:600; color:var(--ch-s400); margin:4px 0; }
  .ch-date-sep::before,.ch-date-sep::after { content:''; flex:1; height:1px; background:var(--ch-s200); }
  .ch-msg { max-width:78%; display:flex; flex-direction:column; animation:ch-msg-in .22s ease both; }
  .ch-msg.me    { align-self:flex-end; align-items:flex-end; }
  .ch-msg.other { align-self:flex-start; align-items:flex-start; }
  .ch-msg-who { font-size:10.5px; font-weight:700; margin-bottom:4px; padding:0 4px; }
  .ch-msg.me    .ch-msg-who { color:var(--ch-g600); }
  .ch-msg.other .ch-msg-who { color:var(--ch-s400); }
  .ch-bubble { padding:10px 13px; border-radius:14px; font-size:13.5px; line-height:1.6; word-break:break-word; }
  .ch-msg.me    .ch-bubble { background:linear-gradient(135deg,var(--ch-g500),var(--ch-g700)); color:#fff; border-bottom-right-radius:4px; box-shadow:0 2px 8px rgba(22,163,74,.2); }
  .ch-msg.other .ch-bubble { background:#fff; color:var(--ch-s900); border:1.5px solid var(--ch-s200); border-bottom-left-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,.06); }
  .ch-bubble.auto { background:linear-gradient(135deg,var(--ch-g50),var(--ch-g100)); border:1.5px solid var(--ch-g200); color:var(--ch-g800); border-radius:12px; }
  .ch-msg-meta { font-size:10.5px; color:var(--ch-s400); margin-top:4px; padding:0 4px; display:flex; align-items:center; gap:4px; }
  .ch-msg.me .ch-msg-meta { color:rgba(255,255,255,.6); }
  .ch-tick { font-size:11px; }
  .ch-tick.read { color:var(--ch-g400); }
  .ch-closed-bar { flex-shrink:0; padding:13px 16px; border-top:1.5px solid var(--ch-s200); background:var(--ch-s50); display:flex; align-items:flex-start; gap:12px; }
  .ch-closed-icon  { font-size:20px; flex-shrink:0; margin-top:1px; }
  .ch-closed-body  { flex:1; min-width:0; }
  .ch-closed-title { font-size:13px; font-weight:700; color:var(--ch-s700); }
  .ch-closed-sub   { font-size:11.5px; color:var(--ch-s400); margin-top:2px; }
  .ch-expiry-row {
    display:flex; align-items:center; gap:7px; margin-top:8px; padding:7px 10px;
    background:var(--ch-o50); border:1.5px solid var(--ch-o200);
    border-radius:8px; font-size:11.5px; color:var(--ch-o700); font-weight:600;
  }
  .ch-expiry-row.expired { background:var(--ch-s100); border-color:var(--ch-s200); color:var(--ch-s500); }
  .ch-expiry-icon  { font-size:14px; flex-shrink:0; }
  .ch-expiry-label { flex:1; }
  .ch-expiry-time  { font-weight:800; font-family:'DM Mono',monospace; font-size:12px; }
  .ch-ended { flex-shrink:0; margin:0 0 6px; background:var(--ch-g50); border:1.5px solid var(--ch-g200); border-radius:10px; padding:11px 14px; display:flex; align-items:center; gap:10px; font-size:12.5px; color:var(--ch-g700); font-weight:600; }
  .ch-qr { padding:8px 14px 2px; display:flex; gap:6px; background:#fff; border-top:1px solid var(--ch-s100); flex-shrink:0; overflow-x:auto; -webkit-overflow-scrolling:touch; flex-wrap:nowrap; }
  .ch-qr::-webkit-scrollbar { display:none; }
  .ch-qr-chip { font-size:11.5px; font-weight:600; padding:5px 12px; border-radius:100px; background:var(--ch-s50); border:1.5px solid var(--ch-s200); color:var(--ch-s500); cursor:pointer; transition:all .15s; white-space:nowrap; flex-shrink:0; -webkit-tap-highlight-color:transparent; }
  .ch-qr-chip:hover { background:var(--ch-g50); border-color:var(--ch-g400); color:var(--ch-g700); }
  .ch-input-area { padding:10px 14px; border-top:1.5px solid var(--ch-s200); display:flex; gap:8px; background:#fff; align-items:flex-end; flex-shrink:0; }
  .ch-input-wrap { flex:1; min-width:0; }
  .ch-textarea {
    width:100%; background:var(--ch-s50); border:1.5px solid var(--ch-s200); border-radius:11px;
    padding:9px 13px; font-family:'DM Sans',sans-serif; font-size:13.5px; color:var(--ch-s900);
    outline:none; resize:none; line-height:1.5; max-height:100px; overflow-y:auto; display:block;
    transition:border-color .2s, box-shadow .2s; -webkit-appearance:none;
  }
  .ch-textarea:focus { border-color:var(--ch-g500); box-shadow:0 0 0 3px rgba(34,197,94,.11); background:#fff; }
  .ch-textarea::placeholder { color:var(--ch-s400); }
  .ch-btn-send {
    padding:9px 16px; border-radius:11px; border:none; flex-shrink:0;
    background:linear-gradient(135deg,var(--ch-g500),var(--ch-g700)); color:#fff;
    font-family:'DM Sans',sans-serif; font-size:13px; font-weight:700;
    cursor:pointer; transition:opacity .2s, transform .15s;
    box-shadow:0 2px 10px rgba(22,163,74,.26); display:flex; align-items:center; gap:5px; white-space:nowrap;
    -webkit-tap-highlight-color:transparent;
  }
  .ch-btn-send:hover   { opacity:.91; transform:translateY(-1px); }
  .ch-btn-send:active  { transform:translateY(0); }
  .ch-btn-send:disabled { opacity:.4; cursor:not-allowed; transform:none; box-shadow:none; }
  .ch-spin { width:13px; height:13px; border-radius:50%; border:2px solid rgba(255,255,255,.3); border-top-color:#fff; animation:ch-spin-a .65s linear infinite; display:none; }
  .ch-waiting-bar { padding:11px 16px; border-top:1.5px solid var(--ch-y200); background:var(--ch-y50); display:flex; align-items:center; gap:10px; flex-shrink:0; font-size:12.5px; color:var(--ch-y800); font-weight:600; }
  .ch-empty { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; color:var(--ch-s400); text-align:center; padding:40px; }
  .ch-empty-icon  { font-size:52px; animation:ch-float 3s ease-in-out infinite; }
  .ch-empty-title { font-size:15px; font-weight:800; color:var(--ch-s700); }
  .ch-empty-sub   { font-size:13px; }
  .ch-no-orders { padding:48px 20px; text-align:center; }
  .ch-no-orders .ico { font-size:46px; margin-bottom:10px; }
  .ch-no-orders .ttl { font-size:14px; font-weight:800; color:var(--ch-s700); margin-bottom:4px; }
  .ch-no-orders .sub { font-size:12.5px; color:var(--ch-s400); }
  .ch-deleted-notice { flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; padding:40px; text-align:center; }
  .ch-deleted-notice .ico { font-size:44px; opacity:.5; }
  .ch-deleted-notice .ttl { font-size:14px; font-weight:800; color:var(--ch-s500); }
  .ch-deleted-notice .sub { font-size:12.5px; color:var(--ch-s400); }
  .ch-list-overlay { display:none; position:absolute; inset:0; background:rgba(0,0,0,.35); z-index:49; backdrop-filter:blur(1px); -webkit-backdrop-filter:blur(1px); }
  .ch-list-overlay.active { display:block; }
  @keyframes ch-pulse  { 0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.4)} 50%{box-shadow:0 0 0 5px rgba(34,197,94,0)} }
  @keyframes ch-float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-7px)} }
  @keyframes ch-msg-in { from{opacity:0;transform:translateY(7px) scale(.97)} to{opacity:1;transform:none} }
  @keyframes ch-spin-a { to{transform:rotate(360deg)} }
  @media (max-width:900px) { .ch-layout { grid-template-columns:230px 1fr; height:calc(100vh - 175px); } }
  @media (max-width:640px) {
    .ch-header-title { font-size:18px; }
    .ch-toggle-btn  { display:flex; }
    .ch-layout { grid-template-columns:1fr; height:calc(100vh - 168px); min-height:400px; border-radius:12px; }
    .ch-panel-list { position:absolute !important; top:0 !important; left:0 !important; width:min(290px,88vw) !important; height:100% !important; z-index:50 !important; transform:translateX(-110%) !important; transition:transform .28s cubic-bezier(.4,0,.2,1) !important; box-shadow:none; }
    .ch-panel-list.open { transform:translateX(0) !important; box-shadow:4px 0 24px rgba(0,0,0,.15) !important; }
    .ch-list-close { display:flex; }
    .ch-back-btn   { display:flex; }
    .ch-panel-win  { grid-column:1; }
    .ch-msg { max-width:88%; }
    .ch-bubble { font-size:13px; padding:9px 12px; }
    .ch-textarea { font-size:13px; }
    .ch-status-pill { padding:3px 8px; font-size:10.5px; }
    .ch-qr { flex-wrap:nowrap; }
  }
  @media (max-width:400px) {
    .ch-win-sub { display:none; } .ch-status-pill { display:none; }
    .ch-input-area { padding:8px 10px; gap:6px; }
    .ch-btn-send { padding:9px 12px; font-size:12px; }
  }
</style>

<div class="ch-root">
  <div class="ch-header">
    <div>
      <div class="ch-header-title">💬 Chat dengan Driver</div>
      <div class="ch-header-sub">Komunikasi langsung dengan driver pengiriman Anda</div>
    </div>
    <button class="ch-toggle-btn" onclick="chOpenList()">
      📋 Pesanan ({{ $activeOrders->count() }})
    </button>
  </div>

  <div class="ch-layout" id="chLayout">
    <div class="ch-list-overlay" id="chOverlay" onclick="chCloseList()"></div>

    {{-- ── PANEL KIRI ── --}}
    <div class="ch-panel-list" id="chPanelList">
      <div class="ch-list-head">
        <span class="ch-list-head-title">Pesanan</span>
        <span class="ch-list-pill">{{ $activeOrders->count() }}</span>
        <button class="ch-list-close" onclick="chCloseList()">✕</button>
      </div>
      <div class="ch-list-body">
        @forelse($activeOrders as $order)
          @php
            $driverName = $order->driver->name ?? 'Menunggu Driver';
            $hasDriver  = $order->driver_id !== null;
            $isClosed   = in_array($order->status, ['selesai','batal']);
            $unread     = \App\Models\Message::where('order_id', $order->id)
                            ->where('sender_id', '!=', auth()->id())
                            ->where('is_read', false)->count();
            $lastMsg    = \App\Models\Message::where('order_id', $order->id)
                            ->notExpired()->latest()->first();
          @endphp
          <div class="ch-item {{ $loop->first ? 'ch-active' : '' }} {{ $isClosed ? 'ch-dimmed' : '' }}"
               id="chItem{{ $order->id }}"
               onclick="chLoad({{ $order->id }},@json($driverName),@json($order->resi),@json($order->status),{{ $hasDriver ? 'true' : 'false' }},this)">
            <div class="ch-av {{ !$hasDriver ? 'ch-gray' : '' }}">
              {{ strtoupper(substr($driverName,0,1)) }}
              @if($hasDriver && !$isClosed)<div class="ch-online-dot"></div>@endif
            </div>
            <div class="ch-item-info">
              <div class="ch-item-name">{{ $driverName }}</div>
              <div class="ch-item-prev" id="chPrev{{ $order->id }}">
                {{ $lastMsg ? Str::limit($lastMsg->message,32) : ($hasDriver ? 'Mulai percakapan...' : 'Menunggu driver...') }}
              </div>
              <div style="display:flex;gap:4px;flex-wrap:wrap;align-items:center;margin-top:3px">
                <span class="ch-resi">{{ $order->resi }}</span>
                @if($order->status==='selesai') <span class="ch-stag selesai">✅ Selesai</span>
                @elseif($order->status==='batal') <span class="ch-stag batal">❌ Batal</span>
                @endif
              </div>
            </div>
            <div class="ch-item-meta">
              <span class="ch-item-time" id="chTime{{ $order->id }}">
                {{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}
              </span>
              <span class="ch-badge" id="chBadge{{ $order->id }}"
                    style="{{ $unread > 0 ? '' : 'display:none' }}">
                {{ $unread > 0 ? $unread : '' }}
              </span>
            </div>
          </div>
        @empty
          <div class="ch-no-orders">
            <div class="ico">🚚</div>
            <div class="ttl">Belum ada pesanan</div>
            <div class="sub">Buat pesanan dulu untuk bisa chat</div>
          </div>
        @endforelse
      </div>
    </div>

    {{-- ── PANEL KANAN ── --}}
    <div class="ch-panel-win" id="chWin">
      <div class="ch-empty">
        <div class="ch-empty-icon">💬</div>
        <div class="ch-empty-title">Pilih percakapan</div>
        <div class="ch-empty-sub">Klik pesanan di sebelah kiri untuk mulai chat</div>
      </div>
    </div>
  </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

const CH_MY_ID  = {{ auth()->id() }};
const CH_CLOSED = ['selesai','batal'];
const CH_QR = [
  '📍 Di mana posisi driver?','⏳ Berapa lama lagi?',
  '✅ Oke, saya tunggu!','🙏 Terima kasih!',
  '❓ Ada kendala?','🏠 Saya sudah di rumah',
];

let chId=null, chStatus=null, chHasDrv=false, chExpiresAt=null;
let chPollMsg=null, chPollStat=null, chCountdownTimer=null;
let chLastCnt=0, chSending=false;

/* ── Drawer ── */
function chOpenList()  { document.getElementById('chPanelList').classList.add('open');    document.getElementById('chOverlay').classList.add('active'); }
function chCloseList() { document.getElementById('chPanelList').classList.remove('open'); document.getElementById('chOverlay').classList.remove('active'); }

/* ── Load percakapan ── */
function chLoad(id, name, resi, status, hasDrv, el) {
  if (chId === id) { chCloseList(); return; }
  chClearAll();
  chId=id; chStatus=status; chHasDrv=hasDrv; chExpiresAt=null; chLastCnt=0;

  document.querySelectorAll('.ch-item').forEach(e => e.classList.remove('ch-active'));
  el.classList.add('ch-active');
  const b = document.getElementById('chBadge'+id);
  if (b) { b.style.display='none'; b.textContent=''; }

  chRender(name, resi, status, hasDrv);
  chFetch();

  // Poll status selalu aktif (untuk dapat expires_at di order closed)
  chPollStat = setInterval(chSync, 5000);
  // Poll pesan hanya untuk order yang masih aktif
  if (!CH_CLOSED.includes(status)) {
    chPollMsg = setInterval(chFetch, 3500);
  }
  chCloseList();
}

/* ── Render window ── */
function chRender(name, resi, status, hasDrv) {
  document.getElementById('chWin').innerHTML = `
    <div class="ch-win-head">
      <button class="ch-back-btn" onclick="chOpenList()">‹</button>
      <div class="ch-win-av ${!hasDrv?'ch-gray':''}">${chEsc(name.charAt(0).toUpperCase())}</div>
      <div style="min-width:0;flex:1">
        <div class="ch-win-name">${chEsc(name)}</div>
        <div class="ch-win-sub">Resi: <span style="font-family:'DM Mono',monospace">${chEsc(resi)}</span></div>
      </div>
      <span class="ch-status-pill" id="chPill"></span>
    </div>
    <div class="ch-msgs" id="chMsgs"></div>
    <div id="chBot"></div>`;
  chPill(status, hasDrv);
  chBot(status, hasDrv);
}

function chPill(status, hasDrv) {
  const p = document.getElementById('chPill'); if (!p) return;
  if      (status==='selesai') { p.className='ch-status-pill selesai'; p.innerHTML='✅ Selesai'; }
  else if (status==='batal')   { p.className='ch-status-pill batal';   p.innerHTML='❌ Batal'; }
  else if (!hasDrv)            { p.className='ch-status-pill pending'; p.innerHTML='⏳ Menunggu'; }
  else { p.className='ch-status-pill aktif'; p.innerHTML='<span class="ch-pdot"></span>Online'; }
}

function chBot(status, hasDrv) {
  const z = document.getElementById('chBot'); if (!z) return;
  if (CH_CLOSED.includes(status)) {
    const ok = status === 'selesai';
    z.innerHTML = `
      <div class="ch-closed-bar">
        <div class="ch-closed-icon">${ok?'🔒':'🚫'}</div>
        <div class="ch-closed-body">
          <div class="ch-closed-title">${ok?'Percakapan telah berakhir':'Order telah dibatalkan'}</div>
          <div class="ch-closed-sub">${ok?'Order selesai. Riwayat tersedia selama 24 jam.':'Order dibatalkan. Riwayat tersedia selama 24 jam.'}</div>
          <div id="chExpiryRow"></div>
        </div>
      </div>`;
    if (chExpiresAt) chRenderCountdown(chExpiresAt);
    return;
  }
  if (!hasDrv) {
    z.innerHTML = `<div class="ch-waiting-bar">⏳ <span>Menunggu driver ditugaskan. Chat tersedia setelah driver menerima order.</span></div>`;
    return;
  }
  z.innerHTML = `
    <div class="ch-qr" id="chQr"></div>
    <div class="ch-input-area">
      <div class="ch-input-wrap">
        <textarea class="ch-textarea" id="chIn" rows="1"
          placeholder="Ketik pesan ke driver…"
          onkeydown="chKey(event)" oninput="chResize(this)"></textarea>
      </div>
      <button class="ch-btn-send" id="chBtn" onclick="chSend()">
        <span class="ch-spin" id="chSpin"></span>
        <span id="chLbl">Kirim ➤</span>
      </button>
    </div>`;
  const qr = document.getElementById('chQr');
  CH_QR.forEach(t => { const c=document.createElement('span'); c.className='ch-qr-chip'; c.textContent=t; c.onclick=()=>chFill(t); qr.appendChild(c); });
  setTimeout(()=>{ const i=document.getElementById('chIn'); if(i) i.focus(); },100);
}

/* ── Countdown 24 jam ── */
function chRenderCountdown(expiresAtStr) {
  if (chCountdownTimer) { clearInterval(chCountdownTimer); chCountdownTimer=null; }
  const expiresAt = new Date(expiresAtStr);
  function tick() {
    const row = document.getElementById('chExpiryRow'); if (!row) return;
    const diff = expiresAt - new Date();
    if (diff <= 0) {
      row.innerHTML = `<div class="ch-expiry-row expired"><span class="ch-expiry-icon">🗑️</span><span class="ch-expiry-label">Riwayat chat telah dihapus secara otomatis.</span></div>`;
      if (chCountdownTimer) { clearInterval(chCountdownTimer); chCountdownTimer=null; }
      const msgs = document.getElementById('chMsgs');
      if (msgs) msgs.innerHTML = `<div class="ch-deleted-notice"><div class="ico">🗑️</div><div class="ttl">Riwayat chat telah dihapus</div><div class="sub">Pesan otomatis dihapus setelah 24 jam order selesai/dibatalkan.</div></div>`;
      return;
    }
    const ts=Math.floor(diff/1000), h=Math.floor(ts/3600), m=Math.floor((ts%3600)/60), s=ts%60;
    const str = h>0 ? `${h}j ${String(m).padStart(2,'0')}m ${String(s).padStart(2,'0')}d` : `${String(m).padStart(2,'0')}m ${String(s).padStart(2,'0')}d`;
    row.innerHTML = `<div class="ch-expiry-row"><span class="ch-expiry-icon">⏳</span><span class="ch-expiry-label">Riwayat dihapus dalam</span><span class="ch-expiry-time">${str}</span></div>`;
  }
  tick();
  chCountdownTimer = setInterval(tick, 1000);
}

/* ── Sync status + expires_at ── */
function chSync() {
  if (!chId) return;
  {{-- PENTING: URL harus /customer/orders/{id}/status sesuai route yang didefinisikan --}}
  axios.get(`/customer/orders/${chId}/status`).then(r => {
    const { status, has_driver, expires_at } = r.data;

    if (expires_at && !chExpiresAt) {
      chExpiresAt = expires_at;
      const row = document.getElementById('chExpiryRow');
      if (row) chRenderCountdown(expires_at);
    }

    if (status === chStatus && has_driver === chHasDrv) return;
    chStatus = status; chHasDrv = has_driver;
    chPill(status, has_driver);
    chBot(status, has_driver);

    const it = document.getElementById('chItem'+chId);
    if (it && CH_CLOSED.includes(status)) it.classList.add('ch-dimmed');

    if (CH_CLOSED.includes(status) && chPollMsg) {
      clearInterval(chPollMsg); chPollMsg=null;
    }
  }).catch(()=>{});
}

/* ── Fetch pesan ── */
function chFetch() {
  if (!chId) return;
  {{-- PENTING: URL harus /customer/orders/{id}/messages sesuai route yang didefinisikan --}}
  axios.get(`/customer/orders/${chId}/messages`).then(r => {
    const msgs = r.data;
    const c = document.getElementById('chMsgs'); if (!c) return;

    if (msgs.length > 0) {
      const last = msgs[msgs.length-1];
      const p = document.getElementById('chPrev'+chId);
      const t = document.getElementById('chTime'+chId);
      if (p) p.textContent = last.message.substring(0,32)+(last.message.length>32?'…':'');
      if (t) t.textContent = chTime(last.created_at);
    }

    if (msgs.length === chLastCnt) return;
    chLastCnt = msgs.length;

    const atBot = c.scrollHeight - c.scrollTop - c.clientHeight < 100;

    if (msgs.length === 0 && CH_CLOSED.includes(chStatus)) {
      c.innerHTML = `<div class="ch-deleted-notice"><div class="ico">🗑️</div><div class="ttl">Riwayat chat telah dihapus</div><div class="sub">Pesan otomatis dihapus setelah 24 jam order selesai/dibatalkan.</div></div>`;
      return;
    }

    let html='', lastDate='';
    msgs.forEach((m,i) => {
      const isMe = m.sender_id == CH_MY_ID;
      const d = new Date(m.created_at).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
      if (d !== lastDate) { html+=`<div class="ch-date-sep">${d}</div>`; lastDate=d; }
      const isAuto = !isMe && i===0 && (m.message.includes('Halo!')||m.message.includes('segera'));
      const tick = isMe ? `<span class="ch-tick ${m.is_read?'read':''}">${m.is_read?'✓✓':'✓'}</span>` : '';
      html += `<div class="ch-msg ${isMe?'me':'other'}">
        <div class="ch-msg-who">${isMe?'Saya':'🚚 Driver'}</div>
        <div class="ch-bubble ${isAuto?'auto':''}">${chEsc(m.message).replace(/\n/g,'<br>')}</div>
        <div class="ch-msg-meta">${chTime(m.created_at)} ${tick}</div>
      </div>`;
    });

    if (CH_CLOSED.includes(chStatus) && msgs.length > 0) {
      const ok = chStatus === 'selesai';
      html += `<div class="ch-ended">🔒 <span>${ok?'Percakapan berakhir — order telah selesai. Riwayat tersedia selama 24 jam.':'Percakapan berakhir — order dibatalkan. Riwayat tersedia selama 24 jam.'}</span></div>`;
    }

    c.innerHTML = html;
    if (atBot) c.scrollTop = c.scrollHeight;
  }).catch(e => console.error('[chat]', e));
}

/* ── Kirim pesan ── */
function chSend() {
  if (CH_CLOSED.includes(chStatus) || !chHasDrv || chSending) return;
  const i=document.getElementById('chIn'), b=document.getElementById('chBtn'),
        s=document.getElementById('chSpin'), l=document.getElementById('chLbl');
  if (!i || !i.value.trim() || !chId) return;
  const txt=i.value.trim(); i.value=''; chResize(i);
  chSending=true;
  if(b) b.disabled=true; if(s) s.style.display='block'; if(l) l.style.display='none';
  {{-- PENTING: URL harus /customer/orders/message sesuai route yang didefinisikan --}}
  axios.post('/customer/orders/message', { order_id:chId, message:txt })
    .then(() => chFetch())
    .catch(e => { i.value=txt; alert(e.response?.data?.message||'Gagal mengirim pesan.'); })
    .finally(() => {
      chSending=false;
      if(b) b.disabled=false; if(s) s.style.display='none';
      if(l) l.style.display='inline'; if(i) i.focus();
    });
}
function chFill(t) { const i=document.getElementById('chIn'); if(i){i.value=t;chResize(i);} chSend(); }
function chKey(e)    { if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();chSend();} }
function chResize(el){ el.style.height='auto'; el.style.height=Math.min(el.scrollHeight,100)+'px'; }
function chEsc(s)    { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function chTime(iso) { return new Date(iso).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}); }
function chClearAll() {
  if(chPollMsg)       { clearInterval(chPollMsg);       chPollMsg=null; }
  if(chPollStat)      { clearInterval(chPollStat);      chPollStat=null; }
  if(chCountdownTimer){ clearInterval(chCountdownTimer); chCountdownTimer=null; }
}

/* ── Auto-load order pertama ── */
@if($activeOrders->count() > 0)
(function(){
  @php
    $f  = $activeOrders->first();
    $fn = $f->driver->name ?? 'Menunggu Driver';
    $fh = $f->driver_id !== null;
  @endphp
  chLoad({{ $f->id }}, @json($fn), @json($f->resi), @json($f->status),
    {{ $fh ? 'true' : 'false' }}, document.getElementById('chItem{{ $f->id }}'));
})();
@endif
</script>
@endsection
@endsection