@extends('layouts.customer')
@section('page_title', 'Detail Pesanan')

@section('content')
<style>
  .detail-wrap { max-width: 780px; }
  .page-header { margin-bottom: 24px; display:flex; align-items:center; gap:12px; }
  .btn-back { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:9px; background:var(--bg-base); border:1.5px solid var(--border); font-size:13px; font-weight:700; color:var(--text-muted); text-decoration:none; transition:background .15s; }
  .btn-back:hover { background:var(--green-100); color:var(--green-700); }

  .detail-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; margin-bottom:16px; }
  .detail-card-header { padding:16px 22px; border-bottom:1.5px solid var(--border); font-size:13.5px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; background:var(--bg-base); justify-content:space-between; }
  .detail-body { padding:22px; }

  .resi-hero { background:linear-gradient(135deg,var(--green-600),var(--green-800)); border-radius:14px; padding:22px 24px; color:#fff; margin-bottom:16px; position:relative; overflow:hidden; }
  .resi-hero::after { content:'🚚'; position:absolute; right:20px; top:50%; transform:translateY(-50%); font-size:64px; opacity:.12; }
  .resi-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1px; opacity:.7; margin-bottom:6px; }
  .resi-code  { font-size:22px; font-weight:800; letter-spacing:1px; margin-bottom:10px; }
  .resi-meta  { display:flex; gap:16px; flex-wrap:wrap; }
  .resi-meta-item { font-size:12px; opacity:.8; display:flex; align-items:center; gap:5px; }

  .status-pill { display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:100px; font-size:12.5px; font-weight:700; }
  .sp-pending  { background:rgba(255,255,255,.2); color:#fff; border:1px solid rgba(255,255,255,.3); }
  .sp-diproses { background:#FFFBEB; color:#D97706; border:1px solid #FEF3C7; }
  .sp-selesai  { background:#ECFDF5; color:#15803D; border:1px solid #A7F3D0; }
  .sp-batal    { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .info-row { display:flex; align-items:flex-start; gap:14px; padding:12px 0; border-bottom:1px solid var(--border); }
  .info-row:last-child { border-bottom:none; }
  .info-icon { width:34px; height:34px; border-radius:9px; background:var(--bg-base); display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
  .info-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:var(--text-muted); margin-bottom:3px; }
  .info-value { font-size:13.5px; font-weight:600; color:var(--text-main); }

  .payment-box { border-radius:14px; padding:20px; margin-bottom:4px; }
  .payment-box.green  { background:linear-gradient(135deg,#ECFDF5,#D1FAE5); border:1.5px solid #A7F3D0; }
  .payment-box.blue   { background:linear-gradient(135deg,#EFF6FF,#DBEAFE); border:1.5px solid #93C5FD; }
  .payment-box.purple { background:linear-gradient(135deg,#FAF5FF,#EDE9FE); border:1.5px solid #C4B5FD; }
  .payment-box.orange { background:linear-gradient(135deg,#FFF7ED,#FED7AA); border:1.5px solid #FDBA74; }

  .payment-title { font-size:14px; font-weight:800; color:var(--text-main); margin-bottom:14px; display:flex; align-items:center; gap:8px; }
  .payment-amount-box { display:flex; align-items:center; justify-content:space-between; background:rgba(255,255,255,.6); border-radius:10px; padding:14px 16px; margin-bottom:14px; }
  .payment-amount-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:var(--text-muted); margin-bottom:3px; }
  .payment-amount-value { font-size:22px; font-weight:800; color:var(--green-700); }

  .pay-status-badge { display:inline-flex; align-items:center; gap:5px; padding:5px 12px; border-radius:100px; font-size:12px; font-weight:700; }
  .psb-lunas   { background:#ECFDF5; color:#15803D; border:1px solid #A7F3D0; }
  .psb-pending { background:#FFFBEB; color:#D97706; border:1px solid #FEF3C7; }
  .psb-verif   { background:#EFF6FF; color:#1D4ED8; border:1px solid #BFDBFE; }
  .psb-ditolak { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .payment-steps { list-style:none; padding:0; margin:0 0 14px; display:flex; flex-direction:column; gap:8px; }
  .payment-steps li { display:flex; align-items:flex-start; gap:10px; font-size:13px; }
  .step-num { width:20px; height:20px; border-radius:50%; background:rgba(255,255,255,.7); display:inline-flex; align-items:center; justify-content:center; font-size:10px; font-weight:800; flex-shrink:0; }
  .payment-note { font-size:12px; color:var(--text-muted); padding:10px 12px; background:rgba(255,255,255,.5); border-radius:8px; margin-top:4px; }

  .qris-box { text-align:center; margin-top:18px; }
  .qris-frame { display:inline-block; background:#fff; padding:14px; border-radius:16px; border:2px solid #E5E7EB; box-shadow:0 4px 16px rgba(0,0,0,.10); }
  .qris-meta  { margin-top:10px; }
  .qris-apps  { display:flex; justify-content:center; gap:8px; flex-wrap:wrap; margin-top:8px; }
  .qris-app-chip { font-size:11px; font-weight:600; padding:3px 10px; border-radius:100px; background:rgba(255,255,255,.7); border:1px solid rgba(0,0,0,.1); color:var(--text-main); }
  .qris-amount-pill { display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,.7); border:1.5px solid rgba(0,0,0,.08); border-radius:10px; padding:8px 16px; margin-top:10px; }

  .btn-konfirmasi { width:100%; padding:12px; border-radius:10px; border:none; background:linear-gradient(135deg,var(--green-500),var(--green-700)); color:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; font-weight:700; cursor:pointer; box-shadow:0 4px 12px rgba(22,163,74,.28); transition:transform .2s,box-shadow .2s; margin-top:14px; display:flex; align-items:center; justify-content:center; gap:8px; }
  .btn-konfirmasi:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(22,163,74,.36); }

  .driver-card { display:flex; align-items:center; gap:14px; padding:14px; background:var(--bg-base); border-radius:12px; }
  .driver-av { width:46px; height:46px; border-radius:50%; background:linear-gradient(135deg,var(--green-500),var(--green-800)); display:flex; align-items:center; justify-content:center; font-size:17px; font-weight:800; color:#fff; flex-shrink:0; }

  .cancel-card { background:#fff; border:1.5px solid #FECACA; border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; margin-bottom:16px; }
  .cancel-card-header { padding:16px 22px; border-bottom:1.5px solid #FECACA; font-size:13.5px; font-weight:700; color:#DC2626; display:flex; align-items:center; gap:8px; background:#FEF2F2; }
  .cancel-card-body { padding:22px; }
  .cancel-warning { display:flex; align-items:flex-start; gap:12px; background:#FFF7ED; border:1.5px solid #FED7AA; border-radius:10px; padding:14px; margin-bottom:18px; }
  .cancel-warning-icon { font-size:20px; flex-shrink:0; }
  .cancel-warning-text { font-size:12.5px; color:#92400E; line-height:1.6; }
  .cancel-label { font-size:12px; font-weight:700; color:var(--text-main); margin-bottom:6px; display:block; }
  .cancel-textarea { width:100%; border:1.5px solid var(--border); border-radius:10px; padding:10px 13px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; color:var(--text-main); resize:vertical; min-height:90px; outline:none; box-sizing:border-box; transition:border-color .2s; }
  .cancel-textarea:focus { border-color:#EF4444; box-shadow:0 0 0 3px rgba(239,68,68,.12); }
  .cancel-char { font-size:11px; color:var(--text-muted); text-align:right; margin-top:4px; }
  .cancel-error { font-size:12px; color:#DC2626; margin-top:6px; display:none; }
  .btn-cancel-submit { width:100%; margin-top:16px; padding:12px; border-radius:10px; border:none; background:linear-gradient(135deg,#EF4444,#DC2626); color:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; font-weight:700; cursor:pointer; box-shadow:0 4px 12px rgba(239,68,68,.28); transition:transform .2s,opacity .2s; display:flex; align-items:center; justify-content:center; gap:8px; }
  .btn-cancel-submit:hover { transform:translateY(-1px); opacity:.9; }
  .btn-cancel-submit:disabled { opacity:.6; cursor:not-allowed; transform:none; }
  .cancel-confirm-wrap { display:none; }
  .cancel-confirm-wrap.show { display:block; }

  .batal-info { display:flex; align-items:flex-start; gap:12px; background:#FEF2F2; border:1.5px solid #FECACA; border-radius:10px; padding:14px; }
  .batal-info-icon { font-size:22px; flex-shrink:0; }
  .batal-info-text { font-size:13px; color:#7F1D1D; line-height:1.6; }
  .batal-alasan { margin-top:8px; font-size:12.5px; background:#fff; border-radius:8px; padding:8px 12px; border:1px solid #FECACA; color:#991B1B; font-style:italic; }

  .alert-success { background:#F0FDF4; border:1.5px solid var(--green-100); border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:13px; font-weight:600; color:var(--green-700); display:flex; align-items:center; gap:8px; }
  .alert-info    { background:#EFF6FF; border:1.5px solid #BFDBFE; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:13px; font-weight:600; color:#1D4ED8; display:flex; align-items:center; gap:8px; }
  .alert-error   { background:#FEF2F2; border:1.5px solid #FECACA; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:13px; font-weight:600; color:#DC2626; display:flex; align-items:center; gap:8px; }

  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}.fade-in:nth-child(4){animation-delay:.16s}
  .fade-in:nth-child(5){animation-delay:.20s}.fade-in:nth-child(6){animation-delay:.24s}
  .fade-in:nth-child(7){animation-delay:.28s}

  .form-control { width:100%; padding:10px 14px; border-radius:10px; border:1.5px solid var(--border); font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; outline:none; background:var(--bg-base); resize:none; min-height:80px; transition:border-color .2s; }
  .form-control:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); background:#fff; }

  /* ── BUKTI PEMBAYARAN ── */
  .proof-section { margin-top:18px; border-top:1.5px dashed rgba(0,0,0,.1); padding-top:18px; }
  .proof-section-title { font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:var(--text-main); margin-bottom:12px; display:flex; align-items:center; gap:6px; }

  .upload-zone { border:2px dashed rgba(0,0,0,.15); border-radius:12px; background:rgba(255,255,255,.55); padding:24px 16px; text-align:center; cursor:pointer; transition:border-color .2s,background .2s; position:relative; overflow:hidden; }
  .upload-zone:hover,.upload-zone.dragover { border-color:var(--green-500); background:rgba(255,255,255,.75); }
  .upload-zone input[type="file"] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
  .upload-icon { font-size:32px; margin-bottom:8px; }
  .upload-text { font-size:13px; font-weight:700; color:var(--text-main); margin-bottom:4px; }
  .upload-hint { font-size:11.5px; color:var(--text-muted); }

  .proof-preview-img { width:100%; max-height:220px; object-fit:contain; border-radius:10px; border:2px solid rgba(255,255,255,.6); box-shadow:0 4px 16px rgba(0,0,0,.12); display:block; background:#fff; }
  .proof-preview-pdf { display:flex; align-items:center; gap:12px; background:rgba(255,255,255,.7); border-radius:10px; padding:14px 16px; border:1.5px solid rgba(0,0,0,.1); }
  .proof-preview-pdf .pdf-icon { font-size:28px; }
  .proof-preview-pdf .pdf-name { font-size:13px; font-weight:700; color:var(--text-main); }

  .proof-status-badge { display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:100px; font-size:12px; font-weight:700; margin-top:10px; }
  .psb-verified { background:#ECFDF5; color:#15803D; border:1px solid #A7F3D0; }
  .psb-waiting  { background:#EFF6FF; color:#1D4ED8; border:1px solid #BFDBFE; }
  .psb-rejected { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .proof-actions { display:flex; gap:8px; margin-top:12px; flex-wrap:wrap; }
  .btn-proof-submit { flex:1; min-width:140px; padding:11px; border-radius:10px; border:none; background:linear-gradient(135deg,#3B82F6,#1D4ED8); color:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:7px; box-shadow:0 4px 12px rgba(59,130,246,.28); transition:transform .2s,opacity .2s; }
  .btn-proof-submit:hover { transform:translateY(-1px); }
  .btn-proof-submit:disabled { opacity:.6; cursor:not-allowed; transform:none; }
  .btn-proof-delete { padding:11px 16px; border-radius:10px; border:1.5px solid #FECACA; background:#FEF2F2; color:#DC2626; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:6px; transition:background .15s; }
  .btn-proof-delete:hover { background:#FEE2E2; }

  /* Lightbox */
  .lightbox-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.85); z-index:9999; align-items:center; justify-content:center; backdrop-filter:blur(4px); }
  .lightbox-overlay.active { display:flex; }
  .lightbox-inner { position:relative; max-width:90vw; max-height:90vh; }
  .lightbox-inner img { max-width:90vw; max-height:85vh; border-radius:12px; box-shadow:0 8px 40px rgba(0,0,0,.5); display:block; }
  .lightbox-close { position:absolute; top:-14px; right:-14px; width:32px; height:32px; border-radius:50%; background:#fff; border:none; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 8px rgba(0,0,0,.25); }
</style>

<div class="detail-wrap">

  <div class="page-header fade-in">
    <a href="{{ route('pesanan') }}" class="btn-back">← Kembali</a>
    <div>
      <h1 style="font-size:20px;font-weight:800;">Detail Pesanan</h1>
      <p style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $order->service_label }}</p>
    </div>
  </div>

  @if(session('success'))
    <div class="alert-success fade-in">✅ {{ session('success') }}</div>
  @endif
  @if(session('info'))
    <div class="alert-info fade-in">ℹ️ {{ session('info') }}</div>
  @endif
  @if(session('error'))
    <div class="alert-error fade-in">❌ {{ session('error') }}</div>
  @endif

  {{-- RESI HERO --}}
  <div class="resi-hero fade-in">
    <div class="resi-label">Nomor Resi</div>
    <div class="resi-code">{{ $order->resi }}</div>
    <div class="resi-meta">
      <div class="resi-meta-item">📅 {{ $order->created_at->format('d M Y, H:i') }}</div>
      <div class="resi-meta-item">{{ $order->vehicle_label }}</div>
      @if($order->distance)
        <div class="resi-meta-item">📏 {{ $order->distance }} km</div>
      @endif
    </div>
    <div style="margin-top:12px">
      @php $st = $order->status; @endphp
      <span class="status-pill {{ match($st){ 'pending'=>'sp-pending','diproses'=>'sp-diproses','selesai'=>'sp-selesai',default=>'sp-batal' } }}">
        {{ $order->status_label }}
      </span>
    </div>
  </div>

  {{-- INFO PESANAN --}}
  <div class="detail-card fade-in">
    <div class="detail-card-header">📋 Informasi Pesanan</div>
    <div class="detail-body">
      <div class="info-row">
        <div class="info-icon">📍</div>
        <div><div class="info-label">Penjemputan</div><div class="info-value">{{ $order->pickup_location }}</div></div>
      </div>
      <div class="info-row">
        <div class="info-icon">🏁</div>
        <div><div class="info-label">Tujuan</div><div class="info-value">{{ $order->destination }}</div></div>
      </div>
      @if($order->service_type === 'kirim_barang')
        <div class="info-row">
          <div class="info-icon">📦</div>
          <div><div class="info-label">Nama Barang</div><div class="info-value">{{ $order->item_name ?? '—' }}</div></div>
        </div>
        <div class="info-row">
          <div class="info-icon">👤</div>
          <div><div class="info-label">Nama Penerima</div><div class="info-value">{{ $order->receiver_name ?? '—' }}</div></div>
        </div>
      @endif
      @if($order->notes)
        <div class="info-row">
          <div class="info-icon">📝</div>
          <div><div class="info-label">Catatan</div><div class="info-value">{{ $order->notes }}</div></div>
        </div>
      @endif
    </div>
  </div>

  {{-- DRIVER --}}
  <div class="detail-card fade-in">
    <div class="detail-card-header">🚚 Informasi Driver</div>
    <div class="detail-body">
      @if($order->driver)
        <div class="driver-card">
          <div class="driver-av">{{ strtoupper(substr($order->driver->name,0,1)) }}</div>
          <div style="flex:1">
            <div style="font-size:14px;font-weight:700;">{{ $order->driver->name }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
              @if($order->driver->vehicle_type){{ ucfirst($order->driver->vehicle_type) }}@endif
              @if($order->driver->plate_number) · {{ strtoupper($order->driver->plate_number) }}@endif
            </div>
          </div>
          @if($order->status === 'diproses')
            <a href="{{ route('chat') }}" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:var(--green-500);color:#fff;font-size:12.5px;font-weight:700;text-decoration:none;">
              💬 Chat
            </a>
          @endif
        </div>
      @else
        <div style="text-align:center;padding:24px;color:var(--text-muted)">
          <div style="font-size:32px;margin-bottom:8px">⏳</div>
          <p style="font-size:13px;">Menunggu driver menerima pesanan...</p>
        </div>
      @endif
    </div>
  </div>

  {{-- PEMBAYARAN --}}
  <div class="detail-card fade-in">
    <div class="detail-card-header">
      💳 Pembayaran
      @php $proofStatus = $order->payment?->status ?? null; @endphp
      @if($order->isPaid())
        <span class="pay-status-badge psb-lunas">✅ Lunas</span>
      @elseif($proofStatus === 'menunggu_verifikasi')
        <span class="pay-status-badge psb-verif">🔍 Menunggu Verifikasi</span>
      @elseif($proofStatus === 'ditolak')
        <span class="pay-status-badge psb-ditolak">❌ Bukti Ditolak</span>
      @else
        <span class="pay-status-badge psb-pending">⏳ Menunggu</span>
      @endif
    </div>
    <div class="detail-body">

      <div class="payment-box {{ $paymentInstructions['color'] }}">
        <div class="payment-title">{{ $paymentInstructions['title'] }}</div>

        <div class="payment-amount-box">
          <div>
            <div class="payment-amount-label">Total Tagihan</div>
            <div class="payment-amount-value">Rp {{ number_format($order->price,0,',','.') }}</div>
          </div>
          @if($order->isPaid())
            <span class="pay-status-badge psb-lunas">✅ Lunas</span>
          @elseif($proofStatus === 'menunggu_verifikasi')
            <span class="pay-status-badge psb-verif">🔍 Diverifikasi</span>
          @elseif($proofStatus === 'ditolak')
            <span class="pay-status-badge psb-ditolak">❌ Ditolak</span>
          @else
            <span class="pay-status-badge psb-pending">⏳ Belum Lunas</span>
          @endif
        </div>

        <ul class="payment-steps">
          @foreach($paymentInstructions['steps'] as $i => $step)
            <li>
              <span class="step-num">{{ $i+1 }}</span>
              <span>{{ $step }}</span>
            </li>
          @endforeach
        </ul>

        @if($paymentInstructions['note'])
          <div class="payment-note">ℹ️ {{ $paymentInstructions['note'] }}</div>
        @endif

        @if($order->payment_method === 'qris' && !$order->isPaid())
          <div class="qris-box">
            <div class="qris-frame">
              <div id="qrcode"></div>
            </div>
            <div class="qris-meta">
              <p style="font-size:12px;font-weight:600;color:var(--text-muted);">🔲 Scan untuk membayar</p>
              <div class="qris-apps">
                @foreach(['GoPay','OVO','DANA','ShopeePay','LinkAja','BCA Mobile','Mandiri Livin','BRI Mobile'] as $app)
                  <span class="qris-app-chip">{{ $app }}</span>
                @endforeach
              </div>
              <div class="qris-amount-pill">
                <span style="font-size:12px;color:var(--text-muted)">Nominal:</span>
                <span style="font-size:15px;font-weight:800;color:var(--green-700)">Rp {{ number_format($order->price,0,',','.') }}</span>
              </div>
            </div>
          </div>
        @endif

        @if($order->payment_method === 'qris' && $order->isPaid())
          <div style="text-align:center;margin-top:16px;">
            <div style="width:80px;height:80px;border-radius:50%;background:#ECFDF5;border:3px solid #A7F3D0;margin:0 auto;display:flex;align-items:center;justify-content:center;font-size:36px;">✅</div>
            <p style="font-size:13px;font-weight:700;color:var(--green-700);margin-top:8px;">Pembayaran QRIS Lunas</p>
          </div>
        @endif

        {{-- ══════════════════════════════════════
             BUKTI PEMBAYARAN — selalu tampil jika bukan cash
             (termasuk setelah pesanan selesai/lunas)
        ══════════════════════════════════════ --}}
        @if($order->payment_method !== 'cash')
        <div class="proof-section">
          <div class="proof-section-title">📎 Bukti Pembayaran</div>

          @php
            $existingProof   = $order->payment?->bukti_pembayaran ?? null;
            $proofUploadedAt = $order->payment?->payment_proof_uploaded_at ?? null;
            $payStatus       = $order->payment?->status ?? null;
          @endphp

          {{-- Tampilkan preview bukti jika sudah pernah upload --}}
          @if($existingProof)
            @php $ext = strtolower(pathinfo($existingProof, PATHINFO_EXTENSION)); @endphp

            <div style="margin-bottom:12px;">
              @if(in_array($ext, ['jpg','jpeg','png']))
                <div style="width:100%;">
                  <img src="{{ Storage::url($existingProof) }}"
                       class="proof-preview-img"
                       onclick="openLightbox('{{ Storage::url($existingProof) }}')"
                       style="cursor:zoom-in;"
                       alt="Bukti Pembayaran">
                  <div style="font-size:11px;color:var(--text-muted);text-align:center;margin-top:5px;">
                    🔍 Klik gambar untuk memperbesar
                  </div>
                </div>
              @else
                <div class="proof-preview-pdf">
                  <span class="pdf-icon">📄</span>
                  <div>
                    <div class="pdf-name">Bukti Pembayaran (PDF)</div>
                    <a href="{{ Storage::url($existingProof) }}" target="_blank"
                       style="font-size:11px;color:#1D4ED8;font-weight:600;">Buka File ↗</a>
                  </div>
                </div>
              @endif
            </div>

            {{-- Status badge --}}
            @if($payStatus === 'lunas')
              <span class="proof-status-badge psb-verified">✅ Pembayaran Terverifikasi</span>
            @elseif($payStatus === 'menunggu_verifikasi')
              <span class="proof-status-badge psb-waiting">🔍 Sedang Diverifikasi Admin</span>
              @if($proofUploadedAt)
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">
                  Diupload {{ \Carbon\Carbon::parse($proofUploadedAt)->diffForHumans() }} · Estimasi 1×24 jam
                </div>
              @endif
            @elseif($payStatus === 'ditolak')
              <span class="proof-status-badge psb-rejected">❌ Bukti Ditolak — Harap Upload Ulang</span>
            @endif
          @endif

          {{-- Form upload / ganti hanya tampil jika BELUM lunas --}}
          @if(!$order->isPaid())

            @if($payStatus === 'ditolak')
              {{-- Ditolak admin — tampilkan warning + form upload ulang --}}
              <div style="background:#FEF2F2;border:1.5px solid #FECACA;border-radius:10px;
                          padding:12px 14px;margin:12px 0;font-size:12.5px;color:#991B1B;
                          display:flex;align-items:flex-start;gap:10px;">
                <span style="font-size:18px;flex-shrink:0">❌</span>
                <div>
                  <strong>Bukti pembayaran ditolak oleh admin.</strong><br>
                  Silakan upload ulang dengan bukti yang benar dan jelas.
                </div>
              </div>
              <form action="{{ route('pesanan.upload-bukti', $order->id) }}" method="POST"
                    enctype="multipart/form-data" id="proofUploadForm">
                @csrf
                <div class="upload-zone" id="uploadZone">
                  <input type="file" name="bukti_pembayaran" id="proofFileInput"
                         accept="image/jpeg,image/png,application/pdf">
                  <div id="uploadPlaceholder">
                    <div class="upload-icon">📎</div>
                    <div class="upload-text">Upload Ulang Bukti Pembayaran</div>
                    <div class="upload-hint">JPG, PNG atau PDF · Maks. 5 MB<br>Klik atau seret file ke sini</div>
                  </div>
                  <div id="uploadSelected" style="display:none;">
                    <div id="selectedPreviewWrap"></div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:6px;" id="selectedFileName"></div>
                  </div>
                </div>
                @error('bukti_pembayaran')
                  <div style="font-size:12px;color:#DC2626;margin-top:6px;">⚠️ {{ $message }}</div>
                @enderror
                <div class="proof-actions">
                  <button type="submit" class="btn-proof-submit" id="proofSubmitBtn" disabled>
                    📤 Kirim Bukti Ulang
                  </button>
                </div>
              </form>

            @elseif($existingProof && $payStatus === 'menunggu_verifikasi')
              {{-- Sudah upload, menunggu verif — bisa ganti --}}
              <form action="{{ route('pesanan.hapus-bukti', $order->id) }}" method="POST"
                    style="margin-top:10px;"
                    onsubmit="return confirm('Hapus bukti dan upload ulang?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-proof-delete" style="width:100%;">
                  🔄 Ganti Bukti Pembayaran
                </button>
              </form>

            @elseif(!$existingProof)
              {{-- Belum upload sama sekali --}}
              <form action="{{ route('pesanan.upload-bukti', $order->id) }}" method="POST"
                    enctype="multipart/form-data" id="proofUploadForm" style="margin-top:12px;">
                @csrf
                <div class="upload-zone" id="uploadZone">
                  <input type="file" name="bukti_pembayaran" id="proofFileInput"
                         accept="image/jpeg,image/png,application/pdf">
                  <div id="uploadPlaceholder">
                    <div class="upload-icon">📎</div>
                    <div class="upload-text">Upload Bukti Pembayaran</div>
                    <div class="upload-hint">JPG, PNG atau PDF · Maks. 5 MB<br>Klik atau seret file ke sini</div>
                  </div>
                  <div id="uploadSelected" style="display:none;">
                    <div id="selectedPreviewWrap"></div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:6px;" id="selectedFileName"></div>
                  </div>
                </div>
                @error('bukti_pembayaran')
                  <div style="font-size:12px;color:#DC2626;margin-top:6px;">⚠️ {{ $message }}</div>
                @enderror
                <div class="proof-actions">
                  <button type="submit" class="btn-proof-submit" id="proofSubmitBtn" disabled>
                    📤 Kirim Bukti Pembayaran
                  </button>
                </div>
                <div class="payment-note" style="margin-top:10px;">
                  ℹ️ Bukti akan diverifikasi admin dalam 1×24 jam. Pastikan nominal dan tanggal transfer terlihat jelas.
                </div>
              </form>
            @endif

          @endif
          {{-- END if !isPaid --}}

        </div>
        @endif
        {{-- END if bukan cash --}}

        @if(!$order->isPaid() && $order->payment_method !== 'cash' && !$order->payment?->bukti_pembayaran)
          <form action="{{ route('pesanan.konfirmasi-bayar', $order->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn-konfirmasi">
              ✅ Saya Sudah Bayar — Konfirmasi Sekarang
            </button>
          </form>
        @endif
      </div>

      @if($order->payment)
        @php $pay = $order->payment; @endphp
        <div style="margin-top:14px;padding:12px 14px;background:var(--bg-base);border-radius:10px;border:1.5px solid var(--border);">
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:8px;">Riwayat Pembayaran</div>
          <div style="display:flex;justify-content:space-between;font-size:13px;">
            <span style="color:var(--text-muted)">Metode</span>
            <span style="font-weight:700;">{{ $pay->method_label }}</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:5px;">
            <span style="color:var(--text-muted)">Status</span>
            <span style="font-weight:700;color:{{
              $pay->status === 'lunas' ? 'var(--green-600)' : ($pay->status === 'ditolak' ? '#DC2626' : ($pay->status === 'menunggu_verifikasi' ? '#1D4ED8' : '#D97706'))
            }}">
              @if($pay->status === 'lunas') ✅ Lunas
              @elseif($pay->status === 'ditolak') ❌ Ditolak Admin
              @elseif($pay->status === 'menunggu_verifikasi') 🔍 Menunggu Verifikasi
              @else ⏳ Menunggu Pembayaran
              @endif
            </span>
          </div>
          @if($pay->bukti_pembayaran)
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:5px;align-items:center;">
              <span style="color:var(--text-muted)">Bukti Upload</span>
              <a href="{{ Storage::url($pay->bukti_pembayaran) }}" target="_blank"
                 style="font-size:12px;color:#1D4ED8;font-weight:700;text-decoration:none;">
                📎 Lihat Bukti ↗
              </a>
            </div>
            @if($pay->payment_proof_uploaded_at)
              <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:5px;">
                <span style="color:var(--text-muted)">Diupload pada</span>
                <span style="font-weight:700;">{{ $pay->payment_proof_uploaded_at->format('d M Y, H:i') }}</span>
              </div>
            @endif
          @endif
          @if($pay->paid_at)
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-top:5px;">
              <span style="color:var(--text-muted)">Dibayar pada</span>
              <span style="font-weight:700;">{{ $pay->paid_at->format('d M Y, H:i') }}</span>
            </div>
          @endif
        </div>
      @endif

    </div>
  </div>

  {{-- BATALKAN PESANAN --}}
  @if(!in_array($order->status, ['selesai', 'batal']))
  <div class="cancel-card fade-in">
    <div class="cancel-card-header">❌ Batalkan Pesanan</div>
    <div class="cancel-card-body">
      <div class="cancel-warning">
        <div class="cancel-warning-icon">⚠️</div>
        <div class="cancel-warning-text">
          Pembatalan pesanan <strong>tidak dapat diurungkan</strong>.
          @if($order->status === 'diproses')
            Driver sudah dalam perjalanan — pastikan Anda sudah menghubungi driver sebelum membatalkan.
          @else
            Pastikan Anda benar-benar ingin membatalkan sebelum melanjutkan.
          @endif
        </div>
      </div>
      <button type="button" id="btnShowCancel"
              style="width:100%;padding:11px;border-radius:10px;border:1.5px solid #FECACA;background:#FEF2F2;color:#DC2626;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:8px;">
        ❌ Batalkan Pesanan Ini
      </button>
      <div class="cancel-confirm-wrap" id="cancelConfirmWrap">
        <hr style="border:none;border-top:1.5px solid #FECACA;margin:18px 0;">
        <form action="{{ route('pesanan.batalkan', $order->id) }}" method="POST" id="cancelForm">
          @csrf @method('PATCH')
          <label class="cancel-label" for="alasanInput">Alasan Pembatalan <span style="color:#DC2626">*</span></label>
          <textarea class="cancel-textarea" id="alasanInput" name="alasan" maxlength="500" placeholder="Contoh: Salah input tujuan, ingin ubah layanan, dll."></textarea>
          <div class="cancel-char"><span id="cancelCharCount">0</span>/500 karakter</div>
          <div class="cancel-error" id="cancelError">⚠️ Alasan pembatalan wajib diisi (minimal 5 karakter).</div>
          <div style="display:flex;gap:10px;margin-top:4px;">
            <button type="button" id="btnHideCancel" style="flex:1;padding:11px;border-radius:10px;border:1.5px solid var(--border);background:#F3F4F6;color:var(--text-main);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;">Batal</button>
            <button type="submit" id="cancelSubmitBtn" class="btn-cancel-submit" style="flex:2;margin-top:0;">
              <span>❌</span> Ya, Batalkan Pesanan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif

  @if($order->status === 'batal')
  <div class="cancel-card fade-in">
    <div class="cancel-card-header">❌ Pesanan Dibatalkan</div>
    <div class="cancel-card-body">
      <div class="batal-info">
        <div class="batal-info-icon">🚫</div>
        <div class="batal-info-text">
          Pesanan ini telah dibatalkan pada <strong>{{ $order->updated_at->format('d M Y, H:i') }}</strong>.
          @if($order->alasan_pembatalan)
            <div class="batal-alasan">"{{ $order->alasan_pembatalan }}"</div>
          @endif
        </div>
      </div>
      <a href="{{ route('kirim-barang') }}" style="display:flex;align-items:center;justify-content:center;gap:8px;margin-top:16px;padding:11px;border-radius:10px;background:linear-gradient(135deg,var(--green-500),var(--green-700));color:#fff;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(22,163,74,.28);">
        + Buat Pesanan Baru
      </a>
    </div>
  </div>
  @endif

  {{-- RATING --}}
  @if($order->status === 'selesai')
  <div class="detail-card fade-in">
    <div class="detail-card-header">⭐ Ulasan Driver</div>
    <div class="detail-body">
      @if($existingRating)
        <div style="text-align:center;padding:16px 0;">
          <div style="font-size:28px;margin-bottom:6px;">
            @for($i=1;$i<=5;$i++){{ $i<=$existingRating->rating?'⭐':'☆' }}@endfor
          </div>
          <p style="font-size:13px;color:var(--text-muted)">{{ $existingRating->comment ?? 'Terima kasih sudah memberi ulasan!' }}</p>
        </div>
      @else
        <form action="{{ route('rating.store') }}" method="POST">
          @csrf
          <input type="hidden" name="order_id"  value="{{ $order->id }}">
          <input type="hidden" name="driver_id" value="{{ $order->driver_id }}">
          <div style="text-align:center;margin-bottom:14px;">
            <p style="font-size:13px;color:var(--text-muted);margin-bottom:10px;">Bagaimana pengalaman kamu?</p>
            <div style="display:flex;justify-content:center;gap:8px;font-size:28px;">
              @for($i=1;$i<=5;$i++)
                <label style="cursor:pointer">
                  <input type="radio" name="rating" value="{{ $i }}" required style="display:none">
                  <span class="star-btn" data-val="{{ $i }}">☆</span>
                </label>
              @endfor
            </div>
          </div>
          <textarea name="comment" class="form-control" placeholder="Tulis ulasan... (opsional)"></textarea>
          <button type="submit" style="width:100%;margin-top:10px;padding:11px;border-radius:10px;border:none;background:linear-gradient(135deg,var(--green-500),var(--green-700));color:#fff;font-weight:700;font-size:13.5px;cursor:pointer;">
            ⭐ Kirim Ulasan
          </button>
        </form>
      @endif
    </div>
  </div>
  @endif

</div>

{{-- LIGHTBOX --}}
<div class="lightbox-overlay" id="lightboxOverlay" onclick="closeLightbox()">
  <div class="lightbox-inner" onclick="event.stopPropagation()">
    <button class="lightbox-close" onclick="closeLightbox()">✕</button>
    <img src="" id="lightboxImg" alt="Bukti Pembayaran">
  </div>
</div>

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  // ── QRIS QR Code ──
  @if($order->payment_method === 'qris' && !$order->isPaid())
  document.addEventListener('DOMContentLoaded', function() {
    const el = document.getElementById('qrcode');
    if (!el) return;
    const qrisData = [
      '00020101021226660014ID.CO.TELKOM.WWW011893600898800000000302150000000000000000303UBE51440014ID.LINKAJA.WWW0215+6289999999990303UBE5204581453033605802ID5910GOKIRIM APP6015JAKARTA SELATAN6105122506304',
      '{{ $order->resi }}',
      '{{ $order->price }}',
    ].join('|');
    new QRCode(el, {
      text: qrisData, width: 200, height: 200,
      colorDark: '#1A2E1E', colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M,
    });
  });
  @endif

  // ── Star rating ──
  document.querySelectorAll('.star-btn').forEach(star => {
    star.addEventListener('mouseover', function() {
      const val = parseInt(this.dataset.val);
      document.querySelectorAll('.star-btn').forEach((s,i) => s.textContent = i < val ? '⭐' : '☆');
    });
    star.addEventListener('click', function() {
      const val = parseInt(this.dataset.val);
      this.previousElementSibling.checked = true;
      document.querySelectorAll('.star-btn').forEach((s,i) => s.textContent = i < val ? '⭐' : '☆');
    });
  });

  // ── Batalkan Pesanan ──
  const btnShow    = document.getElementById('btnShowCancel');
  const btnHide    = document.getElementById('btnHideCancel');
  const wrapCancel = document.getElementById('cancelConfirmWrap');
  const alasanInput = document.getElementById('alasanInput');
  const cancelError = document.getElementById('cancelError');
  const charCount   = document.getElementById('cancelCharCount');
  const submitBtn   = document.getElementById('cancelSubmitBtn');
  const cancelForm  = document.getElementById('cancelForm');
  if (btnShow) {
    btnShow.addEventListener('click', () => { wrapCancel.classList.add('show'); btnShow.style.display='none'; setTimeout(()=>alasanInput.focus(),100); });
    btnHide.addEventListener('click', () => { wrapCancel.classList.remove('show'); btnShow.style.display=''; alasanInput.value=''; charCount.textContent='0'; cancelError.style.display='none'; });
    alasanInput.addEventListener('input', () => { charCount.textContent=alasanInput.value.length; if(alasanInput.value.trim().length>=5) cancelError.style.display='none'; });
    cancelForm.addEventListener('submit', e => {
      if(alasanInput.value.trim().length<5){ e.preventDefault(); cancelError.style.display='block'; alasanInput.focus(); return; }
      submitBtn.disabled=true; submitBtn.innerHTML='⏳ Membatalkan...';
    });
  }

  // ── Upload Bukti Pembayaran ──
  const proofInput          = document.getElementById('proofFileInput');
  const uploadZone          = document.getElementById('uploadZone');
  const uploadPlaceholder   = document.getElementById('uploadPlaceholder');
  const uploadSelected      = document.getElementById('uploadSelected');
  const selectedPreviewWrap = document.getElementById('selectedPreviewWrap');
  const selectedFileName    = document.getElementById('selectedFileName');
  const proofSubmitBtn      = document.getElementById('proofSubmitBtn');

  if (proofInput) {
    uploadZone.addEventListener('dragover', e => { e.preventDefault(); uploadZone.classList.add('dragover'); });
    uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
    uploadZone.addEventListener('drop', e => {
      e.preventDefault();
      uploadZone.classList.remove('dragover');
      if (e.dataTransfer.files.length) {
        proofInput.files = e.dataTransfer.files;
        handleFileSelected(e.dataTransfer.files[0]);
      }
    });

    proofInput.addEventListener('change', function() {
      if (this.files.length) handleFileSelected(this.files[0]);
    });

    function handleFileSelected(file) {
      if (file.size > 5 * 1024 * 1024) {
        alert('❌ Ukuran file melebihi 5 MB. Pilih file yang lebih kecil.');
        proofInput.value = '';
        return;
      }
      uploadPlaceholder.style.display = 'none';
      uploadSelected.style.display    = 'block';
      selectedFileName.textContent    = '📎 ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
      selectedPreviewWrap.innerHTML   = '';
      if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.style.cssText = 'max-width:100%;max-height:160px;border-radius:8px;object-fit:contain;border:2px solid rgba(0,0,0,.1);';
          selectedPreviewWrap.appendChild(img);
        };
        reader.readAsDataURL(file);
      } else {
        selectedPreviewWrap.innerHTML = '<div style="font-size:32px;margin-bottom:4px">📄</div>';
      }
      proofSubmitBtn.disabled = false;
    }

    document.getElementById('proofUploadForm')?.addEventListener('submit', function() {
      if (proofSubmitBtn) {
        proofSubmitBtn.disabled = true;
        proofSubmitBtn.innerHTML = '⏳ Mengupload...';
      }
    });
  }

  // ── Lightbox ──
  function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeLightbox() {
    document.getElementById('lightboxOverlay').classList.remove('active');
    document.body.style.overflow = '';
  }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endsection
@endsection