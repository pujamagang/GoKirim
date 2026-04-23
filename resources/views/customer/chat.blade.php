@extends('layouts.customer') 
@section('page_title', 'Chat dengan Driver')

@section('content')
<style>
  .page-header { margin-bottom: 20px; }
  .page-header h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

  .chat-layout {
    display: grid; grid-template-columns: 280px 1fr; gap: 0;
    background: #fff; border: 1.5px solid var(--border);
    border-radius: var(--radius); box-shadow: var(--shadow-sm);
    overflow: hidden; height: calc(100vh - 210px); min-height: 520px;
  }
  @media(max-width:800px){ .chat-layout{ grid-template-columns:1fr; } }

  /* ── LIST ── */
  .chat-list { border-right: 1.5px solid var(--border); display: flex; flex-direction: column; }
  .chat-list-header {
    padding: 16px 18px; border-bottom: 1.5px solid var(--border);
    background: var(--bg-base);
    display: flex; align-items: center; justify-content: space-between;
  }
  .chat-list-title { font-size: 13px; font-weight: 700; color: var(--text-main); }
  .chat-list-body  { flex: 1; overflow-y: auto; }

  .chat-list-item {
    display: flex; align-items: center; gap: 10px;
    padding: 14px 16px; border-bottom: 1px solid var(--border);
    cursor: pointer; transition: background .15s;
  }
  .chat-list-item:hover, .chat-list-item.active { background: #F0FDF4; }

  .chat-avatar {
    width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--green-600), var(--green-800));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 800; color: #fff;
    position: relative;
  }
  .online-ring {
    position: absolute; bottom: 0; right: 0;
    width: 11px; height: 11px; border-radius: 50%;
    background: #22C55E; border: 2px solid #fff;
  }

  .chat-item-info { flex: 1; min-width: 0; }
  .chat-item-name { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
  .chat-item-last {
    font-size: 11.5px; color: var(--text-muted);
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
  }
  .chat-item-meta { display: flex; flex-direction: column; align-items: flex-end; gap: 5px; flex-shrink: 0; }
  .chat-item-time { font-size: 10.5px; color: var(--text-muted); }
  .unread-badge {
    min-width: 18px; height: 18px; padding: 0 4px;
    border-radius: 9px; background: var(--green-500);
    color: #fff; font-size: 10px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
  }

  .resi-chip {
    display: inline-block; font-size: 10px; font-weight: 700;
    background: var(--green-100); color: var(--green-700);
    padding: 2px 7px; border-radius: 100px; margin-top: 3px;
  }

  /* ── WINDOW ── */
  .chat-window { display: flex; flex-direction: column; }
  .chat-window-header {
    padding: 14px 20px; border-bottom: 1.5px solid var(--border);
    background: var(--bg-base); display: flex; align-items: center; gap: 12px;
  }
  .chat-window-av {
    width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--green-600), var(--green-800));
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 800; color: #fff;
  }
  .chat-window-name { font-size: 14px; font-weight: 700; color: var(--text-main); }
  .chat-window-sub  { font-size: 11.5px; color: var(--text-muted); margin-top: 1px; }

  /* status online */
  .online-status {
    margin-left: auto; display: flex; align-items: center; gap: 5px;
    font-size: 11.5px; color: #16A34A; font-weight: 600;
  }
  .online-status::before {
    content: ''; width: 7px; height: 7px; border-radius: 50%;
    background: #22C55E; animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.45); }
    50%      { box-shadow: 0 0 0 5px rgba(34,197,94,0); }
  }

  /* messages */
  .chat-messages {
    flex: 1; overflow-y: auto; padding: 20px;
    display: flex; flex-direction: column; gap: 14px;
    background: #FAFFFE;
  }

  .msg { max-width: 74%; display: flex; flex-direction: column; }
  .msg.me    { align-self: flex-end; align-items: flex-end; }
  .msg.other { align-self: flex-start; }

  .msg-sender { font-size: 10.5px; font-weight: 700; margin-bottom: 4px; padding: 0 4px; }
  .msg.me    .msg-sender { color: var(--green-600); }
  .msg.other .msg-sender { color: var(--text-muted); }

  .msg-bubble {
    padding: 10px 14px; border-radius: 14px;
    font-size: 13.5px; line-height: 1.55; word-break: break-word;
  }
  .msg.me    .msg-bubble { background: var(--green-500); color: #fff; border-bottom-right-radius: 4px; }
  .msg.other .msg-bubble { background: #fff; color: var(--text-main); border: 1.5px solid var(--border); border-bottom-left-radius: 4px; }

  /* pesan otomatis dari driver */
  .msg-bubble.auto {
    background: linear-gradient(135deg,#ECFDF5,#D1FAE5);
    border: 1.5px solid #A7F3D0; color: #065F46;
    border-radius: 14px;
  }

  .msg-time {
    font-size: 10.5px; color: var(--text-muted);
    margin-top: 4px; padding: 0 4px;
    display: flex; align-items: center; gap: 4px;
  }
  .msg.me .msg-time { color: rgba(255,255,255,0.7); }
  /* centang biru jika sudah dibaca */
  .read-tick { font-size: 11px; }

  /* input */
  .chat-input {
    padding: 12px 16px; border-top: 1.5px solid var(--border);
    display: flex; gap: 10px; background: #fff; align-items: center;
  }
  .chat-input input {
    flex: 1; background: var(--bg-base); border: 1.5px solid var(--border);
    border-radius: 10px; padding: 10px 14px;
    font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px;
    color: var(--text-main); outline: none; transition: border-color .2s;
  }
  .chat-input input:focus { border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,.12); }
  .btn-send {
    padding: 10px 20px; border-radius: 10px; border: none;
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    color: #fff; font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px; font-weight: 700; cursor: pointer;
    transition: opacity .2s, transform .1s; white-space: nowrap;
  }
  .btn-send:hover   { opacity: .92; transform: translateY(-1px); }
  .btn-send:disabled { opacity: .5; cursor: not-allowed; transform: none; }

  /* quick reply */
  .quick-replies {
    padding: 8px 16px 0; display: flex; gap: 7px; flex-wrap: wrap;
    background: #fff; border-top: 1px solid var(--border);
  }
  .qr-chip {
    font-size: 11.5px; font-weight: 600; padding: 5px 12px;
    border-radius: 100px; background: var(--bg-base);
    border: 1.5px solid var(--border); color: var(--text-muted);
    cursor: pointer; transition: all .15s; white-space: nowrap;
  }
  .qr-chip:hover { background: #ECFDF5; border-color: var(--green-500); color: var(--green-700); }

  /* empty state */
  .no-chat {
    flex: 1; display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 12px; color: var(--text-muted);
  }
  .no-orders {
    text-align: center; padding: 40px 20px; color: var(--text-muted);
  }

  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
</style>

<div class="page-header fade-in">
  <h1>💬 Chat dengan Driver</h1>
  <p>Komunikasi langsung dengan driver pengiriman Anda</p>
</div>

<div class="chat-layout fade-in">

  {{-- ── LIST ── --}}
  <div class="chat-list">
    <div class="chat-list-header">
      <span class="chat-list-title">💬 Pesanan Aktif</span>
      <span style="font-size:11px;color:var(--text-muted)">{{ $activeOrders->count() }} chat</span>
    </div>
    <div class="chat-list-body">
      @forelse($activeOrders as $order)
      @php
        $driverName = $order->driver->name ?? 'Menunggu Driver';
        $hasDriver  = $order->driver_id !== null;
        $unread     = \App\Models\Message::where('order_id', $order->id)
                        ->where('sender_id', '!=', auth()->id())
                        ->where('is_read', false)->count();
        $lastMsg    = \App\Models\Message::where('order_id', $order->id)
                        ->latest()->first();
      @endphp
      <div class="chat-list-item {{ $loop->first ? 'active' : '' }}"
           id="listItem{{ $order->id }}"
           onclick="loadChat({{ $order->id }}, '{{ addslashes($driverName) }}', '{{ $order->resi }}', this)">
        <div class="chat-avatar">
          {{ strtoupper(substr($driverName, 0, 1)) }}
          @if($hasDriver)<div class="online-ring"></div>@endif
        </div>
        <div class="chat-item-info">
          <div class="chat-item-name">{{ $driverName }}</div>
          <div class="chat-item-last" id="lastMsg{{ $order->id }}">
            {{ $lastMsg ? Str::limit($lastMsg->message, 30) : $order->resi }}
          </div>
          <span class="resi-chip">{{ $order->resi }}</span>
        </div>
        <div class="chat-item-meta">
          <span class="chat-item-time" id="lastTime{{ $order->id }}">
            {{ $lastMsg ? $lastMsg->created_at->format('H:i') : '' }}
          </span>
          @if($unread > 0)
            <span class="unread-badge" id="badge{{ $order->id }}">{{ $unread }}</span>
          @else
            <span class="unread-badge" id="badge{{ $order->id }}" style="display:none">0</span>
          @endif
        </div>
      </div>
      @empty
      <div class="no-orders">
        <div style="font-size:40px;margin-bottom:12px">🚚</div>
        <p style="font-size:13.5px;font-weight:700;color:var(--text-main);margin-bottom:4px">Belum ada pesanan aktif</p>
        <p style="font-size:12px">Buat pesanan dulu untuk bisa chat dengan driver</p>
      </div>
      @endforelse
    </div>
  </div>

  {{-- ── WINDOW ── --}}
  <div class="chat-window" id="chatWindow">
    <div class="no-chat">
      <div style="font-size:52px">💬</div>
      <p style="font-size:15px;font-weight:800;color:var(--text-main)">Pilih percakapan</p>
      <p style="font-size:13px">Klik pesanan di kiri untuk mulai chat dengan driver</p>
    </div>
  </div>

</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

  let currentOrderId = null;
  let pollInterval   = null;
  let lastMsgCount   = 0;
  const myId         = {{ auth()->id() }};

  // Quick reply untuk customer
  const quickReplies = [
    '📍 Di mana posisi driver sekarang?',
    '⏳ Berapa lama lagi tiba?',
    '✅ Oke, saya tunggu ya',
    '🙏 Terima kasih!',
    '❓ Ada kendala di jalan?',
  ];

  function loadChat(orderId, driverName, resi, el) {
    currentOrderId = orderId;
    lastMsgCount   = 0;

    document.querySelectorAll('.chat-list-item').forEach(e => e.classList.remove('active'));
    el.classList.add('active');

    // Reset badge unread
    const badge = document.getElementById('badge' + orderId);
    if (badge) badge.style.display = 'none';

    const initials = driverName[0].toUpperCase();

    document.getElementById('chatWindow').innerHTML = `
      <div class="chat-window-header">
        <div class="chat-window-av">${initials}</div>
        <div>
          <div class="chat-window-name">🚚 ${driverName}</div>
          <div class="chat-window-sub">Resi: ${resi}</div>
        </div>
        <div class="online-status">Online</div>
      </div>
      <div class="chat-messages" id="msgContainer"></div>
      <div class="quick-replies" id="quickReplies"></div>
      <div class="chat-input">
        <input type="text" id="msgInput" placeholder="Ketik pesan ke driver..."
               onkeypress="if(event.key==='Enter') sendMsg()">
        <button class="btn-send" id="btnSend" onclick="sendMsg()">Kirim ➤</button>
      </div>`;

    // Render quick replies
    const qr = document.getElementById('quickReplies');
    quickReplies.forEach(text => {
      const chip = document.createElement('span');
      chip.className = 'qr-chip';
      chip.textContent = text;
      chip.onclick = () => {
        document.getElementById('msgInput').value = text;
        sendMsg();
      };
      qr.appendChild(chip);
    });

    fetchMessages();
    if (pollInterval) clearInterval(pollInterval);
    pollInterval = setInterval(fetchMessages, 3000);
  }

  function fetchMessages() {
    if (!currentOrderId) return;

    axios.get(`/customer/orders/${currentOrderId}/messages`)
      .then(res => {
        const container = document.getElementById('msgContainer');
        if (!container) return;

        const msgs = res.data;

        // Update preview di list
        if (msgs.length > 0) {
          const last    = msgs[msgs.length - 1];
          const preview = document.getElementById('lastMsg' + currentOrderId);
          const timeEl  = document.getElementById('lastTime' + currentOrderId);
          if (preview) preview.textContent = last.message.substring(0, 30) + (last.message.length > 30 ? '...' : '');
          if (timeEl)  timeEl.textContent  = new Date(last.created_at).toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'});
        }

        if (msgs.length === lastMsgCount) return;
        lastMsgCount = msgs.length;

        const wasAtBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 80;

        container.innerHTML = msgs.map((m, idx) => {
          const isMe   = m.sender_id == myId;
          const isAuto = m.sender_type === 'driver' && idx === 0 &&
                         (m.message.includes('Halo!') || m.message.includes('segera'));
          return `
            <div class="msg ${isMe ? 'me' : 'other'}">
              <div class="msg-sender">${isMe ? 'Saya' : '🚚 Driver'}</div>
              <div class="msg-bubble ${isAuto ? 'auto' : ''}">${escapeHtml(m.message)}</div>
              <div class="msg-time">
                ${formatTime(m.created_at)}
                ${isMe ? `<span class="read-tick">${m.is_read ? '✓✓' : '✓'}</span>` : ''}
              </div>
            </div>`;
        }).join('');

        if (wasAtBottom) container.scrollTop = container.scrollHeight;
      })
      .catch(err => console.error('Gagal fetch pesan:', err));
  }

  function sendMsg() {
    const input = document.getElementById('msgInput');
    const btn   = document.getElementById('btnSend');
    if (!input || !input.value.trim() || !currentOrderId) return;

    const text = input.value.trim();
    input.value  = '';
    btn.disabled = true;

    axios.post('/customer/orders/message', {
      order_id: currentOrderId,
      message:  text,
    })
    .then(() => fetchMessages())
    .catch(err => {
      alert(err.response?.data?.message || 'Gagal mengirim pesan');
      input.value = text;
    })
    .finally(() => { btn.disabled = false; input.focus(); });
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;').replace(/\n/g,'<br>');
  }

  function formatTime(iso) {
    return new Date(iso).toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'});
  }

  // Auto-load percakapan pertama
  @if($activeOrders->count() > 0)
  const firstOrder = @json($activeOrders->first());
  const driverName = firstOrder.driver?.name ?? 'Menunggu Driver';
  loadChat(
    firstOrder.id,
    driverName,
    firstOrder.resi,
    document.getElementById('listItem' + firstOrder.id)
  );
  @endif
</script>
@endsection
@endsection