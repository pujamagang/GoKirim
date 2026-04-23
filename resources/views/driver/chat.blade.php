@extends('layouts.driver')
@section('page_title', 'Chat dengan Customer')
@section('content')

<style>
  .page-header{margin-bottom:20px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  .chat-layout{
    display:grid;grid-template-columns:260px 1fr;gap:0;
    background:#fff;border:1.5px solid var(--border);
    border-radius:var(--radius);box-shadow:var(--shadow-sm);
    overflow:hidden;height:calc(100vh - 200px);min-height:500px;
  }
  @media(max-width:800px){.chat-layout{grid-template-columns:1fr;}}

  /* LIST */
  .chat-list{border-right:1.5px solid var(--border);display:flex;flex-direction:column;}
  .chat-list-header{
    padding:16px;border-bottom:1.5px solid var(--border);
    font-size:13px;font-weight:700;color:var(--text-main);
    background:var(--bg-base);
  }
  .chat-list-body{flex:1;overflow-y:auto;}
  .chat-list-item{
    display:flex;align-items:center;gap:10px;padding:13px 16px;
    border-bottom:1px solid var(--border);cursor:pointer;transition:background .15s;
  }
  .chat-list-item:hover,.chat-list-item.active{background:#F0FDF4;}
  .chat-avatar{
    width:36px;height:36px;border-radius:50%;
    background:linear-gradient(135deg,var(--green-500),var(--green-700));
    display:flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:800;color:#fff;flex-shrink:0;
    position:relative;
  }
  .chat-name{font-size:13px;font-weight:700;color:var(--text-main);}
  .chat-last{font-size:11.5px;color:var(--text-muted);margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}

  /* unread badge di list */
  .unread-badge{
    margin-left:auto;min-width:18px;height:18px;border-radius:9px;
    background:var(--green-500);color:#fff;font-size:10px;font-weight:700;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;padding:0 4px;
  }

  /* CHAT WINDOW */
  .chat-window{display:flex;flex-direction:column;}
  .chat-window-header{
    padding:14px 20px;border-bottom:1.5px solid var(--border);
    background:var(--bg-base);display:flex;align-items:center;gap:10px;
  }
  .chat-window-name{font-size:14px;font-weight:700;color:var(--text-main);}
  .chat-window-sub{font-size:11.5px;color:var(--text-muted);}

  .chat-messages{
    flex:1;overflow-y:auto;padding:20px;
    display:flex;flex-direction:column;gap:12px;background:#FAFFFE;
  }

  /* bubble */
  .msg{max-width:72%;display:flex;flex-direction:column;}
  .msg.me{align-self:flex-end;align-items:flex-end;}
  .msg.other{align-self:flex-start;}
  .msg-bubble{
    padding:10px 14px;border-radius:14px;
    font-size:13px;line-height:1.6;word-break:break-word;
  }
  .msg.me    .msg-bubble{background:var(--green-500);color:#fff;border-bottom-right-radius:4px;}
  .msg.other .msg-bubble{background:#fff;color:var(--text-main);border:1.5px solid var(--border);border-bottom-left-radius:4px;}

  /* label sender */
  .msg-sender{font-size:10.5px;font-weight:700;margin-bottom:3px;padding:0 4px;}
  .msg.me    .msg-sender{color:var(--green-600);}
  .msg.other .msg-sender{color:var(--text-muted);}

  /* pesan otomatis */
  .msg-bubble.auto{
    background:linear-gradient(135deg,#ECFDF5,#D1FAE5);
    border:1px solid #A7F3D0;color:#065F46;
    border-radius:14px;
  }

  .msg-time{font-size:10.5px;color:var(--text-muted);margin-top:4px;padding:0 4px;}

  /* input area */
  .chat-input{
    padding:14px 16px;border-top:1.5px solid var(--border);
    display:flex;gap:10px;background:#fff;align-items:center;
  }
  .chat-input input{
    flex:1;background:var(--bg-base);border:1.5px solid var(--border);
    border-radius:10px;padding:10px 14px;
    font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;
    color:var(--text-main);outline:none;transition:border-color .2s;
  }
  .chat-input input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);}
  .btn-send{
    padding:10px 18px;border-radius:10px;border:none;
    background:linear-gradient(135deg,var(--green-500),var(--green-700));
    color:#fff;font-family:'Plus Jakarta Sans',sans-serif;
    font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;
    transition:opacity .2s;
  }
  .btn-send:disabled{opacity:.5;cursor:not-allowed;}

  /* quick reply chips */
  .quick-replies{
    padding:8px 16px 0;display:flex;gap:7px;flex-wrap:wrap;background:#fff;
    border-top:1px solid var(--border);
  }
  .qr-chip{
    font-size:11.5px;font-weight:600;padding:5px 12px;border-radius:100px;
    background:var(--bg-base);border:1.5px solid var(--border);
    color:var(--text-muted);cursor:pointer;transition:all .15s;white-space:nowrap;
  }
  .qr-chip:hover{background:#ECFDF5;border-color:var(--green-500);color:var(--green-700);}

  .no-chat{
    flex:1;display:flex;align-items:center;justify-content:center;
    flex-direction:column;gap:12px;color:var(--text-muted);
  }

  /* typing indicator */
  .typing-dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--text-muted);animation:typing .9s infinite;}
  .typing-dot:nth-child(2){animation-delay:.2s}
  .typing-dot:nth-child(3){animation-delay:.4s}
  @keyframes typing{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-5px)}}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
</style>

<div class="page-header fade-in">
  <h1>💬 Chat dengan Customer</h1>
  <p>Komunikasi langsung dengan customer Anda</p>
</div>

<div class="chat-layout fade-in">

  {{-- LIST --}}
  <div class="chat-list">
    <div class="chat-list-header">💬 Percakapan ({{ $activeOrders->count() }})</div>
    <div class="chat-list-body">
      @forelse($activeOrders as $order)
      <div class="chat-list-item {{ $loop->first ? 'active' : '' }}"
           id="listItem{{ $order->id }}"
           onclick="loadChat({{ $order->id }}, '{{ addslashes($order->user->name ?? 'Customer') }}', '{{ $order->resi }}', this)">
        <div class="chat-avatar">{{ strtoupper(substr($order->user->name??'C',0,1)) }}</div>
        <div style="flex:1;min-width:0">
          <div class="chat-name">{{ $order->user->name ?? 'Customer' }}</div>
          <div class="chat-last" id="lastMsg{{ $order->id }}">{{ $order->resi }}</div>
        </div>
        {{-- unread badge, diupdate JS --}}
        <span class="unread-badge" id="badge{{ $order->id }}" style="display:none">0</span>
      </div>
      @empty
      <div style="text-align:center;padding:30px 16px;color:var(--text-muted);font-size:13px">
        <div style="font-size:32px;margin-bottom:8px">💬</div>
        Tidak ada order aktif
      </div>
      @endforelse
    </div>
  </div>

  {{-- WINDOW --}}
  <div class="chat-window" id="chatWindow">
    <div class="no-chat">
      <div style="font-size:48px">💬</div>
      <p style="font-size:14px;font-weight:700;color:var(--text-main)">Pilih percakapan</p>
      <p style="font-size:13px">Klik order di sebelah kiri untuk mulai chat</p>
    </div>
  </div>

</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

  let currentOrderId   = null;
  let pollInterval     = null;
  let lastMsgCount     = 0;
  const myId           = {{ auth()->id() }};
  const myName         = '{{ addslashes(auth()->user()->name) }}';

  // ── Pesan quick reply ──
  const quickReplies = [
    '🚚 Saya segera menuju lokasi Anda',
    '📍 Saya sudah tiba di lokasi',
    '✅ Pengiriman selesai, terima kasih!',
    '⏳ Mohon tunggu sebentar ya',
    '❓ Ada yang bisa saya bantu?',
  ];

  function loadChat(orderId, customerName, resi, el) {
    currentOrderId = orderId;
    lastMsgCount   = 0;

    // update active list item
    document.querySelectorAll('.chat-list-item').forEach(e => e.classList.remove('active'));
    el.classList.add('active');

    // sembunyikan badge unread
    const badge = document.getElementById('badge' + orderId);
    if (badge) badge.style.display = 'none';

    // render window
    document.getElementById('chatWindow').innerHTML = `
      <div class="chat-window-header">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#22C55E,#166534);
             display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#fff">
          ${customerName[0].toUpperCase()}
        </div>
        <div>
          <div class="chat-window-name">${customerName}</div>
          <div class="chat-window-sub">Resi: ${resi}</div>
        </div>
      </div>
      <div class="chat-messages" id="msgContainer"></div>
      <div class="quick-replies" id="quickReplies"></div>
      <div class="chat-input">
        <input type="text" id="msgInput" placeholder="Ketik pesan..."
               onkeypress="if(event.key==='Enter') sendMsg()">
        <button class="btn-send" id="btnSend" onclick="sendMsg()">Kirim ➤</button>
      </div>`;

    // render quick reply chips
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
    axios.get(`/driver/orders/${currentOrderId}/messages`)
      .then(res => {
        const container = document.getElementById('msgContainer');
        if (!container) return;

        const msgs = res.data;

        // Update last message preview di list
        if (msgs.length > 0) {
          const last = msgs[msgs.length - 1];
          const preview = document.getElementById('lastMsg' + currentOrderId);
          if (preview) preview.textContent = last.message.substring(0, 35) + (last.message.length > 35 ? '...' : '');
        }

        // Hanya re-render jika ada pesan baru
        if (msgs.length === lastMsgCount) return;
        lastMsgCount = msgs.length;

        const wasAtBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 60;

        container.innerHTML = msgs.map(m => {
          const isMe   = m.sender_id == myId;
          const isAuto = m.message.includes('Halo!') && m.sender_type === 'driver' && m.id === msgs[0]?.id;
          return `
            <div class="msg ${isMe ? 'me' : 'other'}">
              <div class="msg-sender">${isMe ? 'Saya' : (m.sender_type === 'driver' ? '🚚 Driver' : '👤 Customer')}</div>
              <div class="msg-bubble ${isAuto ? 'auto' : ''}">${escapeHtml(m.message)}</div>
              <div class="msg-time">${formatTime(m.created_at)}</div>
            </div>`;
        }).join('');

        if (wasAtBottom || msgs.length === lastMsgCount) {
          container.scrollTop = container.scrollHeight;
        }
      })
      .catch(err => console.error('Gagal fetch pesan:', err));
  }

  function sendMsg() {
    const input = document.getElementById('msgInput');
    const btn   = document.getElementById('btnSend');
    if (!input || !input.value.trim() || !currentOrderId) return;

    const text = input.value.trim();
    input.value = '';
    btn.disabled = true;

    axios.post('/driver/orders/message', {
      order_id: currentOrderId,
      message:  text,
    })
    .then(() => fetchMessages())
    .catch(err => {
      alert(err.response?.data?.message || 'Gagal mengirim pesan');
      input.value = text; // kembalikan teks jika gagal
    })
    .finally(() => { btn.disabled = false; input.focus(); });
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;').replace(/\n/g,'<br>');
  }

  function formatTime(iso) {
    return new Date(iso).toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' });
  }

  // Auto-load chat pertama jika ada
  @if($activeOrders->count() > 0)
  const firstOrder = @json($activeOrders->first());
  loadChat(
    firstOrder.id,
    firstOrder.user?.name ?? 'Customer',
    firstOrder.resi,
    document.getElementById('listItem' + firstOrder.id)
  );
  @endif
</script>
@endsection
@endsection