@extends('layouts.customer')

@section('page_title', 'Kirim Barang')

@section('content')

<style>
  /* ══════════════════════════════════════════════
     BASE & LAYOUT
  ══════════════════════════════════════════════ */
  .form-wrap { max-width: 740px; }
  .page-header { margin-bottom: 24px; }
  .page-header h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

  .form-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 16px; }
  .form-card-header { padding: 16px 22px; border-bottom: 1.5px solid var(--border); font-size: 13.5px; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 8px; background: var(--bg-base); }
  .form-body { padding: 22px; }

  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
  @media(max-width:600px){
    .form-row, .form-row-3 { grid-template-columns: 1fr !important; }
  }

  .form-group { margin-bottom: 16px; }
  .form-group:last-child { margin-bottom: 0; }
  .form-label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-muted); margin-bottom: 7px; }
  .form-control { width: 100%; background: var(--bg-base); border: 1.5px solid var(--border); border-radius: 10px; padding: 11px 14px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; color: var(--text-main); outline: none; transition: border-color .2s, box-shadow .2s; box-sizing: border-box; }
  .form-control::placeholder { color: #A3B9AC; }
  .form-control:focus { border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,0.12); background: #fff; }
  textarea.form-control { resize: vertical; min-height: 90px; }

  /* ══════════════════════════════════════════════
     INPUT DENGAN SUFFIX (kg)
  ══════════════════════════════════════════════ */
  .input-suffix-wrap { position: relative; }
  .input-suffix-wrap .form-control { padding-right: 42px; }
  .input-suffix {
    position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
    font-size: 12px; color: var(--text-muted); font-weight: 700;
    pointer-events: none; user-select: none;
  }

  /* ══════════════════════════════════════════════
     LOKASI INPUT
  ══════════════════════════════════════════════ */
  .loc-wrap { position: relative; margin-bottom: 12px; }
  .loc-wrap:last-child { margin-bottom: 0; }
  .loc-badge {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    width: 22px; height: 22px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px; font-weight: 800; color: #fff; z-index: 1; pointer-events: none;
  }
  .loc-badge.green { background: #16A34A; }
  .loc-badge.red   { background: #DC2626; }
  .loc-wrap .form-control { padding-left: 44px; padding-right: 36px; }
  .loc-clear {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    background: #F1F5F9; border: none; border-radius: 50%; width: 22px; height: 22px;
    font-size: 11px; color: #64748B; cursor: pointer; display: none;
    align-items: center; justify-content: center;
  }
  .loc-wrap .form-control:not(:placeholder-shown) ~ .loc-clear { display: flex; }

  /* Autocomplete dropdown */
  .autocomplete-list {
    position: absolute; top: calc(100% + 4px); left: 0; right: 0;
    background: #fff; border: 1.5px solid var(--border);
    border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.12);
    z-index: 9999; max-height: 220px; overflow-y: auto;
    display: none;
  }
  .autocomplete-list.open { display: block; }
  .ac-item {
    padding: 10px 14px; font-size: 13px; cursor: pointer;
    display: flex; align-items: flex-start; gap: 10px;
    border-bottom: 1px solid #F1F5F9; transition: background .1s;
  }
  .ac-item:last-child { border-bottom: none; }
  .ac-item:hover, .ac-item.active { background: #F0FDF4; }
  .ac-icon { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
  .ac-main { font-weight: 600; color: var(--text-main); line-height: 1.3; }
  .ac-sub  { font-size: 11px; color: var(--text-muted); }
  .ac-loading { padding: 14px; text-align: center; font-size: 13px; color: var(--text-muted); }

  /* Koneksi titik penjemputan-tujuan */
  .loc-connector { display: flex; align-items: center; gap: 10px; padding: 4px 0 4px 21px; margin: -4px 0; }
  .loc-connector-line {
    width: 2px; height: 20px; background: repeating-linear-gradient(
      to bottom, #CBD5E1 0, #CBD5E1 4px, transparent 4px, transparent 8px
    );
    margin-left: 10px;
  }

  /* ══════════════════════════════════════════════
     PETA
  ══════════════════════════════════════════════ */
  #mapBox {
    width: 100%; height: 240px; border-radius: 12px;
    border: 1.5px solid var(--border); margin-top: 16px;
    display: none; overflow: hidden; position: relative; z-index: 0;
  }
  #mapBox.show { display: block; }

  /* ══════════════════════════════════════════════
     JARAK CARD
  ══════════════════════════════════════════════ */
  .distance-card {
    background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
    border: 1.5px solid #86EFAC; border-radius: 12px;
    padding: 14px 16px; display: flex; align-items: center; gap: 14px;
    margin-top: 14px; display: none;
  }
  .distance-card.show { display: flex; }
  .dist-icon { font-size: 26px; flex-shrink: 0; }
  .dist-km   { font-size: 20px; font-weight: 800; color: var(--green-700); }
  .dist-dur  { font-size: 13px; font-weight: 600; color: #2563EB; }
  .dist-sep  { color: var(--text-muted); margin: 0 4px; }
  .dist-sub  { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }

  .dist-placeholder {
    background: var(--bg-base); border: 1.5px solid var(--border);
    border-radius: 12px; padding: 14px 16px;
    font-size: 13px; color: var(--text-muted); font-style: italic;
    display: flex; align-items: center; gap: 10px; margin-top: 14px;
  }

  /* ══════════════════════════════════════════════
     KENDARAAN & PEMBAYARAN
  ══════════════════════════════════════════════ */
  .vehicle-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .vehicle-opt   { display: none; }
  .vehicle-label { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 12px; border: 1.5px solid var(--border); background: var(--bg-base); cursor: pointer; transition: all .2s; }
  .vehicle-opt:checked + .vehicle-label { border-color: var(--green-500); background: #F0FDF4; box-shadow: 0 0 0 3px rgba(34,197,94,0.10); }
  .vehicle-icon  { font-size: 24px; }
  .vehicle-name  { font-size: 13px; font-weight: 700; color: var(--text-main); }
  .vehicle-price { font-size: 11px; color: var(--text-muted); }

  .payment-info { margin-top: 14px; padding: 11px 14px; border-radius: 10px; background: var(--bg-base); border: 1.5px solid var(--border); font-size: 12.5px; color: var(--text-muted); line-height: 1.5; }

  /* ══════════════════════════════════════════════
     VOUCHER
  ══════════════════════════════════════════════ */
  .voucher-row { display: flex; gap: 8px; }
  .voucher-code-input { flex: 1; background: var(--bg-base); border: 1.5px solid var(--border); border-radius: 10px; padding: 11px 14px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; color: var(--text-main); outline: none; transition: border-color .2s; text-transform: uppercase; letter-spacing: 1px; }
  .voucher-code-input::placeholder { text-transform: none; letter-spacing: 0; color: #A3B9AC; }
  .voucher-code-input:focus { border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,0.12); background: #fff; }
  .btn-voucher { padding: 11px 18px; border-radius: 10px; border: none; background: var(--green-600,#16a34a); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; color: #fff; cursor: pointer; white-space: nowrap; transition: opacity .2s; }
  .btn-voucher:hover { opacity: .85; }
  .voucher-status { margin-top: 10px; padding: 10px 14px; border-radius: 10px; font-size: 12.5px; font-weight: 600; display: none; align-items: center; gap: 8px; }
  .voucher-status.success { background: #F0FDF4; border: 1.5px solid #86EFAC; color: var(--green-700,#15803d); display: flex; }
  .voucher-status.error   { background: #FEF2F2; border: 1.5px solid #FECACA; color: #DC2626; display: flex; }
  .voucher-list-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--text-muted); margin: 14px 0 8px; padding-top: 14px; border-top: 1.5px solid var(--border); }
  .voucher-chips { display: flex; flex-wrap: wrap; gap: 8px; }
  .voucher-chip { padding: 6px 12px; border-radius: 999px; border: 1.5px solid var(--border); font-size: 12px; font-weight: 600; cursor: pointer; background: var(--bg-base); color: var(--text-main); transition: all .15s; display: flex; align-items: center; gap: 6px; }
  .voucher-chip:hover { border-color: var(--green-500); color: var(--green-700,#15803d); background: #F0FDF4; }
  .voucher-chip .chip-badge { font-size: 10px; font-weight: 700; background: #DCFCE7; color: var(--green-700,#15803d); padding: 2px 7px; border-radius: 999px; }
  .voucher-chip.active { border-color: var(--green-500); background: #F0FDF4; color: var(--green-700,#15803d); }
  .voucher-empty { font-size: 12.5px; color: var(--text-muted); font-style: italic; }

  /* ══════════════════════════════════════════════
     PRICE BOX
  ══════════════════════════════════════════════ */
  .price-box { background: linear-gradient(135deg, var(--green-600), var(--green-800)); border-radius: var(--radius); padding: 20px 24px; color: #fff; display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
  .price-label { font-size: 12px; opacity: .75; font-weight: 600; margin-bottom: 4px; }
  .price-orig  { font-size: 13px; opacity: .65; text-decoration: line-through; margin-bottom: 2px; display: none; }
  .price-value { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }
  .price-note  { font-size: 11px; opacity: .65; margin-top: 3px; }
  .discount-badge { display: none; margin-top: 6px; background: rgba(255,255,255,0.18); border-radius: 999px; padding: 4px 10px; font-size: 11px; font-weight: 700; }

  /* ══════════════════════════════════════════════
     WEIGHT BADGE di price box
  ══════════════════════════════════════════════ */
  .weight-badge {
    display: none; margin-top: 5px;
    background: rgba(255,255,255,0.15); border-radius: 999px;
    padding: 3px 10px; font-size: 11px; font-weight: 600;
    align-items: center; gap: 4px;
  }
  .weight-badge.show { display: inline-flex; }

  /* ══════════════════════════════════════════════
     CATATAN LOKASI
  ══════════════════════════════════════════════ */
  .loc-note-wrap { margin-top: 8px; position: relative; }
  .loc-note-wrap textarea.form-control {
    font-size: 12.5px; padding: 9px 13px 9px 36px;
    border-radius: 9px; border-style: dashed;
    color: var(--text-muted); background: var(--bg-base);
    resize: none; height: 38px; min-height: unset;
    overflow: hidden; line-height: 1.5;
    transition: height .25s ease, border-color .2s, box-shadow .2s, background .2s;
  }
  .loc-note-wrap textarea.form-control:focus {
    height: 72px; overflow: auto; border-style: solid;
    border-color: var(--green-500);
    box-shadow: 0 0 0 3px rgba(34,197,94,0.10);
    background: #fff; color: var(--text-main);
  }
  .loc-note-wrap textarea.form-control::placeholder { color: #B0C4BB; font-style: italic; }
  .loc-note-icon {
    position: absolute; left: 11px; top: 10px;
    font-size: 13px; pointer-events: none; opacity: .45;
  }

  /* ══════════════════════════════════════════════
     WEIGHT WARNING
  ══════════════════════════════════════════════ */
  .weight-warning {
    display: none; margin-top: 10px;
    background: #FFF7ED; border: 1.5px solid #FED7AA;
    border-radius: 10px; padding: 10px 14px;
    font-size: 12.5px; font-weight: 600; color: #C2410C;
    align-items: center; gap: 8px;
  }
  .weight-warning.show { display: flex; }
  .weight-surcharge {
    display: none; margin-top: 10px;
    background: #FFF7ED; border: 1.5px solid #FED7AA;
    border-radius: 10px; padding: 10px 14px;
    font-size: 12.5px; color: #92400E;
    align-items: center; gap: 8px;
  }
  .weight-surcharge.show { display: flex; }

  .btn-submit { width: 100%; padding: 13px; border-radius: 11px; border: none; background: linear-gradient(135deg, var(--green-500), var(--green-700)); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; color: #fff; cursor: pointer; box-shadow: 0 4px 14px rgba(22,163,74,0.30); transition: transform .2s, box-shadow .2s; }
  .btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(22,163,74,0.38); }
  .btn-submit:disabled { opacity: .5; cursor: not-allowed; }

  .alert-success { background: #F0FDF4; border: 1.5px solid var(--green-100); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px; font-weight: 600; color: var(--green-700); display: flex; align-items: center; gap: 8px; }
  .alert-error   { background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 13px; font-weight: 600; color: #DC2626; }

  .spinner { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(0,0,0,.1); border-top-color: var(--green-600); border-radius: 50%; animation: spin .7s linear infinite; vertical-align: middle; margin-right: 5px; }
  @keyframes spin { to { transform: rotate(360deg); } }

  .fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.04s } .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s } .fade-in:nth-child(4){ animation-delay:.16s }
  .fade-in:nth-child(5){ animation-delay:.20s } .fade-in:nth-child(6){ animation-delay:.24s }
  .fade-in:nth-child(7){ animation-delay:.28s } .fade-in:nth-child(8){ animation-delay:.32s }
</style>

{{-- Leaflet CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<div class="form-wrap">
  <div class="page-header fade-in">
    <h1>📦 Kirim Barang</h1>
    <p>Isi detail pengiriman untuk membuat pesanan baru</p>
  </div>

  @if(session('success'))
    <div class="alert-success fade-in">✅ {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert-error fade-in">❌ {{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('kirim-barang.store') }}" id="kirimForm">
    @csrf

    {{-- ═══════════════════════════════════════
         LOKASI
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">📍 Titik Penjemputan & Tujuan</div>
      <div class="form-body">

        {{-- Penjemputan --}}
        <label class="form-label">Lokasi Penjemputan</label>
        <div class="loc-wrap" id="wrapPickup">
          <div class="loc-badge green">A</div>
          <input type="text" id="pickupInput" name="pickup_location" class="form-control"
            placeholder="Ketik nama tempat atau alamat..."
            value="{{ old('pickup_location') }}" autocomplete="off" required>
          <button type="button" class="loc-clear" onclick="clearLoc('pickup')">✕</button>
          <div class="autocomplete-list" id="acPickup"></div>
        </div>

        {{-- Catatan penjemputan --}}
        <div class="loc-note-wrap">
          <span class="loc-note-icon">📝</span>
          <textarea name="pickup_note" class="form-control"
            placeholder="Catatan detail penjemputan: nomor rumah, lantai, patokan, dll..."
            rows="1">{{ old('pickup_note') }}</textarea>
        </div>

        {{-- Garis penghubung --}}
        <div class="loc-connector">
          <div class="loc-connector-line"></div>
        </div>

        {{-- Tujuan --}}
        <label class="form-label" style="margin-top:4px">Tujuan Pengiriman</label>
        <div class="loc-wrap" id="wrapDest">
          <div class="loc-badge red">B</div>
          <input type="text" id="destInput" name="destination" class="form-control"
            placeholder="Ketik nama tempat atau alamat..."
            value="{{ old('destination') }}" autocomplete="off" required>
          <button type="button" class="loc-clear" onclick="clearLoc('dest')">✕</button>
          <div class="autocomplete-list" id="acDest"></div>
        </div>

        {{-- Catatan tujuan --}}
        <div class="loc-note-wrap">
          <span class="loc-note-icon">📝</span>
          <textarea name="dest_note" class="form-control"
            placeholder="Catatan detail tujuan: nomor rumah, lantai, nama gedung, patokan, dll..."
            rows="1">{{ old('dest_note') }}</textarea>
        </div>

        {{-- Peta Leaflet --}}
        <div id="mapBox"></div>

        {{-- Info jarak --}}
        <div class="dist-placeholder" id="distPlaceholder">
          🗺️ Isi kedua lokasi untuk melihat rute & jarak otomatis
        </div>
        <div class="distance-card" id="distCard">
          <div class="dist-icon">📏</div>
          <div>
            <div>
              <span class="dist-km" id="distKm">–</span>
              <span class="dist-sep">·</span>
              <span class="dist-dur" id="distDur">–</span>
            </div>
            <div class="dist-sub" id="distSub">–</div>
          </div>
        </div>

        {{-- Hidden fields ke controller --}}
        <input type="hidden" name="distance"   id="distanceHidden" value="{{ old('distance', 1) }}">
        <input type="hidden" name="pickup_lat" id="pickupLat"      value="">
        <input type="hidden" name="pickup_lng" id="pickupLng"      value="">
        <input type="hidden" name="dest_lat"   id="destLat"        value="">
        <input type="hidden" name="dest_lng"   id="destLng"        value="">
      </div>
    </div>

    {{-- ═══════════════════════════════════════
         DETAIL BARANG
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">📋 Detail Barang</div>
      <div class="form-body">

        <div class="form-row-3">
          {{-- Nama Barang --}}
          <div class="form-group">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="item_name" class="form-control"
              placeholder="Cth: Dokumen, Makanan" value="{{ old('item_name') }}" required>
          </div>

          {{-- Berat Barang --}}
          <div class="form-group">
            <label class="form-label">Berat Barang</label>
            <div class="input-suffix-wrap">
              <input type="number" name="weight_kg" id="weightKg" class="form-control"
                placeholder="0.0" min="0.1" max="9999" step="0.1"
                value="{{ old('weight_kg') }}" required
                oninput="updatePrice()">
              <span class="input-suffix">kg</span>
            </div>
            <div class="weight-warning" id="weightWarning">
              ⚠️ <span id="weightWarningText"></span>
            </div>
            <div class="weight-surcharge" id="weightSurcharge">
              📦 <span id="weightSurchargeText"></span>
            </div>
          </div>

          {{-- Nama Penerima --}}
          <div class="form-group">
            <label class="form-label">Nama Penerima</label>
            <input type="text" name="receiver_name" class="form-control"
              placeholder="Nama lengkap penerima" value="{{ old('receiver_name') }}" required>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Catatan (opsional)</label>
          <textarea name="notes" class="form-control"
            placeholder="Cth: Barang mudah pecah, titipkan ke satpam, dll">{{ old('notes') }}</textarea>
        </div>
      </div>
    </div>

    {{-- ═══════════════════════════════════════
         KENDARAAN
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">🚗 Pilih Kendaraan</div>
      <div class="form-body">
        <div class="vehicle-grid">
          <div>
            <input type="radio" name="vehicle_type" id="v-motor" value="motor"
              class="vehicle-opt" {{ old('vehicle_type','motor')=='motor'?'checked':'' }} onchange="updatePrice()">
            <label for="v-motor" class="vehicle-label">
              <span class="vehicle-icon">🏍️</span>
              <div>
                <div class="vehicle-name">Motor</div>
                <div class="vehicle-price">Rp 2.000/km · Maks 15 kg</div>
              </div>
            </label>
          </div>
          <div>
            <input type="radio" name="vehicle_type" id="v-mobil" value="mobil"
              class="vehicle-opt" {{ old('vehicle_type')=='mobil'?'checked':'' }} onchange="updatePrice()">
            <label for="v-mobil" class="vehicle-label">
              <span class="vehicle-icon">🚗</span>
              <div>
                <div class="vehicle-name">Mobil</div>
                <div class="vehicle-price">Rp 5.000/km · Maks 75 kg</div>
              </div>
            </label>
          </div>
        </div>
      </div>
    </div>

    {{-- ═══════════════════════════════════════
         PEMBAYARAN
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">💳 Metode Pembayaran</div>
      <div class="form-body">
        <div class="vehicle-grid">
          <div>
            <input type="radio" name="payment_method" id="p-cash" value="cash"
              class="vehicle-opt" {{ old('payment_method','cash')=='cash'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-cash" class="vehicle-label">
              <span class="vehicle-icon">💵</span>
              <div><div class="vehicle-name">Tunai</div><div class="vehicle-price">Bayar ke driver</div></div>
            </label>
          </div>
          <div>
            <input type="radio" name="payment_method" id="p-transfer" value="transfer"
              class="vehicle-opt" {{ old('payment_method')=='transfer'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-transfer" class="vehicle-label">
              <span class="vehicle-icon">🏦</span>
              <div><div class="vehicle-name">Transfer Bank</div><div class="vehicle-price">BRI, BCA, Mandiri</div></div>
            </label>
          </div>
          <div>
            <input type="radio" name="payment_method" id="p-ewallet" value="ewallet"
              class="vehicle-opt" {{ old('payment_method')=='ewallet'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-ewallet" class="vehicle-label">
              <span class="vehicle-icon">📱</span>
              <div><div class="vehicle-name">E-Wallet</div><div class="vehicle-price">GoPay, OVO, DANA</div></div>
            </label>
          </div>
          <div>
            <input type="radio" name="payment_method" id="p-qris" value="qris"
              class="vehicle-opt" {{ old('payment_method')=='qris'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-qris" class="vehicle-label">
              <span class="vehicle-icon">⬛</span>
              <div><div class="vehicle-name">QRIS</div><div class="vehicle-price">Scan & bayar</div></div>
            </label>
          </div>
        </div>
        <div class="payment-info" id="paymentInfo">
          💵 Siapkan uang tunai saat driver tiba. Driver akan konfirmasi jumlah akhir.
        </div>
      </div>
    </div>

    {{-- ═══════════════════════════════════════
         VOUCHER
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">🎟️ Voucher Diskon</div>
      <div class="form-body">
        <div class="voucher-row">
          <input type="text" id="voucherInput" class="voucher-code-input"
            placeholder="Masukkan kode voucher..." maxlength="50"
            onkeydown="if(event.key==='Enter'){event.preventDefault();applyVoucher();}">
          <button type="button" class="btn-voucher" onclick="applyVoucher()">Pakai</button>
        </div>
        <div class="voucher-status" id="voucherStatus"></div>
        <input type="hidden" name="voucher_code"    id="voucherCode"    value="{{ old('voucher_code') }}">
        <input type="hidden" name="discount_amount" id="discountAmount" value="{{ old('discount_amount',0) }}">
        <input type="hidden" name="final_price"     id="finalPrice"     value="0">

        <div class="voucher-list-label">Voucher tersedia</div>
        @if(isset($vouchers) && $vouchers->isNotEmpty())
          <div class="voucher-chips">
            @foreach($vouchers as $v)
              <div class="voucher-chip {{ old('voucher_code')===$v->code?'active':'' }}"
                   onclick="useVoucherChip('{{ $v->code }}',this)" title="{{ $v->description }}">
                {{ $v->code }}
                <span class="chip-badge">
                  @if($v->discount_type==='persen') {{ (int)$v->discount_value }}%
                  @else Rp {{ number_format($v->discount_value,0,',','.') }} @endif
                </span>
              </div>
            @endforeach
          </div>
        @else
          <p class="voucher-empty">Tidak ada voucher aktif saat ini.</p>
        @endif
      </div>
    </div>

    {{-- ═══════════════════════════════════════
         HARGA
    ════════════════════════════════════════ --}}
    <div class="price-box fade-in">
      <div>
        <div class="price-label">Estimasi Harga</div>
        <div class="price-orig"  id="priceOrig"></div>
        <div class="price-value" id="priceDisplay">–</div>
        <div class="price-note"  id="priceNote">Isi lokasi untuk kalkulasi harga</div>
        <div class="discount-badge" id="discountBadge"></div>
        <div class="weight-badge"   id="weightBadge">⚖️ <span id="weightBadgeText"></span></div>
      </div>
      <div style="font-size:40px;opacity:.25">💰</div>
    </div>

    <button type="submit" class="btn-submit fade-in" id="submitBtn" disabled>
      🚀 Buat Pesanan Sekarang
    </button>
  </form>
</div>

@section('scripts')
{{-- Leaflet JS --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// ══════════════════════════════════════════════════
// DATA VOUCHER
// ══════════════════════════════════════════════════
const VOUCHERS = {
  @isset($vouchers)
    @foreach($vouchers as $v)
      "{{ $v->code }}": {
        discount_type:  "{{ $v->discount_type }}",
        discount_value: {{ (float) $v->discount_value }},
        description:    "{{ addslashes($v->description ?? '') }}",
        min_order:      {{ (float) ($v->min_order ?? 0) }},
        sisa_kuota:     {{ (int) ($v->quota - $v->used_count) }},
      },
    @endforeach
  @endisset
};

// ══════════════════════════════════════════════════
// STATE
// ══════════════════════════════════════════════════
let appliedVoucher = null;
let distanceKm     = 0;
let pickupCoord    = null;   // { lat, lng, label }
let destCoord      = null;
let map            = null;
let markerPickup   = null;
let markerDest     = null;
let routeLayer     = null;
let acTimer        = {};

// ══════════════════════════════════════════════════
// INISIALISASI LEAFLET MAP
// ══════════════════════════════════════════════════
function initMap() {
  map = L.map('mapBox', { zoomControl: true, attributionControl: false })
    .setView([-7.7956, 110.3695], 13);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
  }).addTo(map);

  window.iconGreen = L.divIcon({
    html: '<div style="background:#16A34A;color:#fff;width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.25)"></div>',
    iconSize: [28, 28], iconAnchor: [14, 28], className: ''
  });
  window.iconRed = L.divIcon({
    html: '<div style="background:#DC2626;color:#fff;width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.25)"></div>',
    iconSize: [28, 28], iconAnchor: [14, 28], className: ''
  });
}

document.addEventListener('DOMContentLoaded', initMap);

// ══════════════════════════════════════════════════
// AUTOCOMPLETE — Nominatim
// ══════════════════════════════════════════════════
function setupAutocomplete(inputId, listId, type) {
  const input = document.getElementById(inputId);
  const list  = document.getElementById(listId);

  input.addEventListener('input', () => {
    clearTimeout(acTimer[type]);
    const q = input.value.trim();
    if (q.length < 3) { list.classList.remove('open'); return; }
    acTimer[type] = setTimeout(() => searchPlace(q, list, type), 400);
  });

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !list.contains(e.target)) {
      list.classList.remove('open');
    }
  });

  input.addEventListener('keydown', e => {
    const items  = list.querySelectorAll('.ac-item');
    const active = list.querySelector('.ac-item.active');
    if (e.key === 'ArrowDown') {
      e.preventDefault();
      const next = active ? active.nextElementSibling : items[0];
      if (next) { active && active.classList.remove('active'); next.classList.add('active'); }
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      const prev = active ? active.previousElementSibling : items[items.length - 1];
      if (prev) { active && active.classList.remove('active'); prev.classList.add('active'); }
    } else if (e.key === 'Enter') {
      e.preventDefault();
      if (active) active.click();
    } else if (e.key === 'Escape') {
      list.classList.remove('open');
    }
  });
}

async function searchPlace(query, list, type) {
  list.innerHTML = '<div class="ac-loading"><span class="spinner"></span> Mencari...</div>';
  list.classList.add('open');

  try {
    const url = `https://nominatim.openstreetmap.org/search?` +
      `q=${encodeURIComponent(query + ' Indonesia')}&` +
      `format=json&limit=6&addressdetails=1&countrycodes=id&accept-language=id`;

    const res  = await fetch(url, { headers: { 'Accept-Language': 'id' } });
    const data = await res.json();

    if (!data.length) {
      list.innerHTML = '<div class="ac-loading">Lokasi tidak ditemukan</div>';
      return;
    }

    list.innerHTML = '';
    data.forEach(place => {
      const name    = place.display_name.split(',')[0];
      const subname = place.display_name.split(',').slice(1, 3).join(',').trim();
      const icon    = getPlaceIcon(place.type, place.class);

      const item = document.createElement('div');
      item.className = 'ac-item';
      item.innerHTML = `
        <span class="ac-icon">${icon}</span>
        <div>
          <div class="ac-main">${name}</div>
          <div class="ac-sub">${subname}</div>
        </div>`;

      item.addEventListener('click', () => {
        const coord = { lat: parseFloat(place.lat), lng: parseFloat(place.lon), label: place.display_name };
        selectPlace(type, coord, place.display_name.split(',').slice(0, 2).join(',').trim());
        list.classList.remove('open');
      });

      list.appendChild(item);
    });
  } catch (err) {
    list.innerHTML = '<div class="ac-loading">⚠️ Gagal memuat. Cek koneksi internet.</div>';
  }
}

function getPlaceIcon(type, cls) {
  const icons = {
    restaurant: '🍽️', cafe: '☕', school: '🏫', hospital: '🏥',
    hotel: '🏨', supermarket: '🛒', bank: '🏦', mosque: '🕌',
    church: '⛪', park: '🌳', pharmacy: '💊', fuel: '⛽',
    bus_stop: '🚌', station: '🚉', airport: '✈️',
  };
  return icons[type] || (cls === 'highway' ? '🛣️' : '📍');
}

// ══════════════════════════════════════════════════
// PILIH LOKASI
// ══════════════════════════════════════════════════
function selectPlace(type, coord, label) {
  if (type === 'pickup') {
    pickupCoord = coord;
    document.getElementById('pickupInput').value = label;
    document.getElementById('pickupLat').value   = coord.lat;
    document.getElementById('pickupLng').value   = coord.lng;

    if (markerPickup) map.removeLayer(markerPickup);
    markerPickup = L.marker([coord.lat, coord.lng], { icon: iconGreen })
      .addTo(map)
      .bindPopup('🟢 <b>Penjemputan</b><br>' + label);
  } else {
    destCoord = coord;
    document.getElementById('destInput').value = label;
    document.getElementById('destLat').value   = coord.lat;
    document.getElementById('destLng').value   = coord.lng;

    if (markerDest) map.removeLayer(markerDest);
    markerDest = L.marker([coord.lat, coord.lng], { icon: iconRed })
      .addTo(map)
      .bindPopup('🔴 <b>Tujuan</b><br>' + label);
  }

  document.getElementById('mapBox').classList.add('show');
  setTimeout(() => map.invalidateSize(), 100);

  if (pickupCoord && destCoord) {
    calcRoute();
    map.fitBounds([
      [pickupCoord.lat, pickupCoord.lng],
      [destCoord.lat, destCoord.lng]
    ], { padding: [40, 40] });
  } else {
    map.setView([coord.lat, coord.lng], 15);
  }
}

function clearLoc(type) {
  if (type === 'pickup') {
    pickupCoord = null;
    document.getElementById('pickupInput').value = '';
    document.getElementById('pickupLat').value   = '';
    document.getElementById('pickupLng').value   = '';
    if (markerPickup) { map.removeLayer(markerPickup); markerPickup = null; }
  } else {
    destCoord = null;
    document.getElementById('destInput').value = '';
    document.getElementById('destLat').value   = '';
    document.getElementById('destLng').value   = '';
    if (markerDest) { map.removeLayer(markerDest); markerDest = null; }
  }
  if (routeLayer) { map.removeLayer(routeLayer); routeLayer = null; }
  distanceKm = 0;
  document.getElementById('distanceHidden').value = 0;
  document.getElementById('distCard').classList.remove('show');
  document.getElementById('distPlaceholder').style.display = 'flex';
  updatePrice();
}

// ══════════════════════════════════════════════════
// HITUNG RUTE — OSRM
// ══════════════════════════════════════════════════
async function calcRoute() {
  if (!pickupCoord || !destCoord) return;

  document.getElementById('distPlaceholder').innerHTML =
    '<span class="spinner"></span> Menghitung rute...';
  document.getElementById('distPlaceholder').style.display = 'flex';
  document.getElementById('distCard').classList.remove('show');

  try {
    const url = `https://router.project-osrm.org/route/v1/driving/` +
      `${pickupCoord.lng},${pickupCoord.lat};${destCoord.lng},${destCoord.lat}` +
      `?overview=full&geometries=geojson`;

    const res  = await fetch(url);
    const data = await res.json();

    if (data.code !== 'Ok' || !data.routes.length) {
      document.getElementById('distPlaceholder').textContent =
        '❌ Rute tidak ditemukan. Coba lokasi yang lebih spesifik.';
      distanceKm = 0; updatePrice(); return;
    }

    const route = data.routes[0];
    distanceKm  = Math.ceil(route.distance / 100) / 10;

    const totalMenit = Math.ceil(route.duration / 60);
    const durText = totalMenit >= 60
      ? Math.floor(totalMenit / 60) + ' jam ' + (totalMenit % 60) + ' menit'
      : totalMenit + ' menit';

    if (routeLayer) map.removeLayer(routeLayer);
    routeLayer = L.geoJSON(route.geometry, {
      style: { color: '#16A34A', weight: 5, opacity: .85 }
    }).addTo(map);

    document.getElementById('distPlaceholder').style.display = 'none';
    document.getElementById('distCard').classList.add('show');
    document.getElementById('distKm').textContent  = distanceKm + ' km';
    document.getElementById('distDur').textContent = '~' + durText;
    document.getElementById('distSub').textContent =
      pickupCoord.label.split(',')[0] + ' → ' + destCoord.label.split(',')[0];

    document.getElementById('distanceHidden').value = distanceKm;
    updatePrice();
  } catch (err) {
    document.getElementById('distPlaceholder').textContent =
      '⚠️ Gagal menghitung rute. Cek koneksi internet.';
    distanceKm = 0; updatePrice();
  }
}

// ══════════════════════════════════════════════════
// KALKULASI HARGA
// ══════════════════════════════════════════════════

// Konfigurasi berat & tarif tambahan
const VEHICLE_CONFIG = {
  motor: { rate: 2000, maxKg: 15,  label: 'Rp 2.000/km' },
  mobil: { rate: 5000, maxKg: 75,  label: 'Rp 5.000/km' },
};
const SURCHARGE_PER_KG = 2000; // Rp per kg kelebihan

function updatePrice() {
  const isMobil  = document.getElementById('v-mobil').checked;
  const vType    = isMobil ? 'mobil' : 'motor';
  const cfg      = VEHICLE_CONFIG[vType];
  const km       = distanceKm;
  const btn      = document.getElementById('submitBtn');

  // ── Berat ──
  const kg           = parseFloat(document.getElementById('weightKg')?.value) || 0;
  const kgBadge      = document.getElementById('weightBadge');
  const kgText       = document.getElementById('weightBadgeText');
  const warnEl       = document.getElementById('weightWarning');
  const warnText     = document.getElementById('weightWarningText');
  const surchargeEl  = document.getElementById('weightSurcharge');
  const surchargeText= document.getElementById('weightSurchargeText');

  // Reset warning
  warnEl.classList.remove('show');
  surchargeEl.classList.remove('show');

  let surchargeKg   = 0;
  let surchargeRp   = 0;

  if (kg > 0) {
    kgText.textContent = kg + ' kg';
    kgBadge.classList.add('show');

    if (kg > cfg.maxKg) {
      surchargeKg = Math.ceil(kg - cfg.maxKg);   // dibulatkan ke atas
      surchargeRp = surchargeKg * SURCHARGE_PER_KG;

      warnText.textContent =
        `Berat melebihi batas ${vType} (maks ${cfg.maxKg} kg). `
        + `Kelebihan ${(kg - cfg.maxKg).toFixed(1)} kg → dibulatkan jadi ${surchargeKg} kg.`;
      warnEl.classList.add('show');

      surchargeText.textContent =
        `Biaya kelebihan berat: ${surchargeKg} kg × Rp 2.000 = Rp ${surchargeRp.toLocaleString('id-ID')}`;
      surchargeEl.classList.add('show');
    }
  } else {
    kgBadge.classList.remove('show');
  }

  // ── Blokir submit jika berat belum diisi ──
  if (km <= 0) {
    document.getElementById('priceDisplay').textContent    = '–';
    document.getElementById('priceNote').textContent       = 'Isi lokasi untuk kalkulasi harga';
    document.getElementById('priceOrig').style.display     = 'none';
    document.getElementById('discountBadge').style.display = 'none';
    document.getElementById('finalPrice').value            = 0;
    btn.disabled = true;
    return;
  }

  btn.disabled = false;

  // ── Hitung harga ──
  const baseKm   = Math.round(km * cfg.rate);   // biaya jarak
  const base     = baseKm + surchargeRp;         // total sebelum diskon
  let   final    = base;
  let   disc     = 0;

  if (appliedVoucher) {
    if (base < appliedVoucher.min_order) {
      showVoucherStatus('error', '⚠️ Voucher berlaku untuk pesanan minimal Rp ' +
        appliedVoucher.min_order.toLocaleString('id-ID'));
      clearVoucher(); return;
    }
    disc  = appliedVoucher.discount_type === 'persen'
      ? Math.round(base * appliedVoucher.discount_value / 100)
      : Math.min(appliedVoucher.discount_value, base);
    final = base - disc;
  }

  // ── Tampilkan harga ──
  document.getElementById('priceDisplay').textContent = 'Rp ' + final.toLocaleString('id-ID');

  // Baris info: jarak + tarif + berat (+ surcharge jika ada)
  let noteArr = [`${km} km × ${cfg.label}`];
  if (kg > 0) noteArr.push(`⚖️ ${kg} kg`);
  if (surchargeRp > 0) noteArr.push(`+Rp ${surchargeRp.toLocaleString('id-ID')} (kelebihan berat)`);
  document.getElementById('priceNote').textContent = noteArr.join(' · ');

  if (appliedVoucher && disc > 0) {
    document.getElementById('priceOrig').textContent       = 'Rp ' + base.toLocaleString('id-ID');
    document.getElementById('priceOrig').style.display     = 'block';
    document.getElementById('discountBadge').textContent   = labelDiskon(appliedVoucher) + ' (−Rp ' + disc.toLocaleString('id-ID') + ')';
    document.getElementById('discountBadge').style.display = 'inline-block';
  } else {
    document.getElementById('priceOrig').style.display     = 'none';
    document.getElementById('discountBadge').style.display = 'none';
  }

  document.getElementById('discountAmount').value = disc;
  document.getElementById('finalPrice').value     = final;
}

function labelDiskon(v) {
  return v.discount_type === 'persen'
    ? 'Diskon ' + v.discount_value + '%'
    : 'Potongan Rp ' + v.discount_value.toLocaleString('id-ID');
}

// ══════════════════════════════════════════════════
// PAYMENT INFO
// ══════════════════════════════════════════════════
const PAY_MSG = {
  cash:     '💵 Siapkan uang tunai saat driver tiba. Driver akan konfirmasi jumlah akhir.',
  transfer: '🏦 Nomor rekening akan dikirim via WhatsApp setelah pesanan dikonfirmasi.',
  ewallet:  '📱 Link pembayaran akan dikirim ke nomor HP Anda setelah pesanan dikonfirmasi.',
  qris:     '⬛ Kode QRIS akan ditampilkan setelah pesanan dikonfirmasi oleh driver.',
};
function updatePaymentInfo() {
  document.getElementById('paymentInfo').textContent =
    PAY_MSG[document.querySelector('input[name="payment_method"]:checked').value];
}

// ══════════════════════════════════════════════════
// VOUCHER
// ══════════════════════════════════════════════════
function useVoucherChip(code, el) {
  document.getElementById('voucherInput').value = code;
  document.querySelectorAll('.voucher-chip').forEach(c => c.classList.remove('active'));
  if (el) el.classList.add('active');
  applyVoucher();
}

function applyVoucher() {
  const code = document.getElementById('voucherInput').value.trim().toUpperCase();
  document.getElementById('voucherInput').value = code;
  if (!code) { showVoucherStatus('error','❌ Masukkan kode voucher.'); return; }
  const v = VOUCHERS[code];
  if (!v) { clearVoucher(); showVoucherStatus('error','❌ Kode tidak ditemukan atau kadaluarsa.'); return; }
  if (v.sisa_kuota <= 0) { clearVoucher(); showVoucherStatus('error','❌ Kuota voucher habis.'); return; }
  appliedVoucher = { ...v, code };
  document.getElementById('voucherCode').value = code;
  document.querySelectorAll('.voucher-chip').forEach(c => {
    c.classList.toggle('active', c.childNodes[0]?.textContent?.trim() === code);
  });
  showVoucherStatus('success', '✅ ' + labelDiskon(appliedVoucher) + ' berhasil diterapkan!' +
    (v.sisa_kuota < 5 ? ' (Sisa ' + v.sisa_kuota + ' kuota)' : ''));
  updatePrice();
}

function clearVoucher() {
  appliedVoucher = null;
  document.getElementById('voucherCode').value = '';
  document.querySelectorAll('.voucher-chip').forEach(c => c.classList.remove('active'));
  updatePrice();
}

function showVoucherStatus(type, msg) {
  const el = document.getElementById('voucherStatus');
  el.className = 'voucher-status ' + type;
  el.textContent = msg;
}

// ══════════════════════════════════════════════════
// INIT
// ══════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
  setupAutocomplete('pickupInput', 'acPickup', 'pickup');
  setupAutocomplete('destInput',   'acDest',   'dest');

  // Restore voucher setelah validation error
  const oldCode = document.getElementById('voucherCode').value;
  if (oldCode && VOUCHERS[oldCode]) {
    document.getElementById('voucherInput').value = oldCode;
    appliedVoucher = { ...VOUCHERS[oldCode], code: oldCode };
  }

  // Trigger updatePrice jika ada nilai berat dari old()
  updatePrice();
});
</script>
@endsection
@endsection