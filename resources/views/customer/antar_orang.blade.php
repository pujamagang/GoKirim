@extends('layouts.customer')

@section('page_title', 'Antar Orang')

@section('content')

<style>
  .form-wrap { max-width: 740px; }
  .page-header { margin-bottom: 24px; }
  .page-header h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

  .form-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 16px; }
  .form-card-header { padding: 16px 22px; border-bottom: 1.5px solid var(--border); font-size: 13.5px; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 8px; background: var(--bg-base); }
  .form-body { padding: 22px; }

  .form-group { margin-bottom: 16px; }
  .form-group:last-child { margin-bottom: 0; }
  .form-label { display: block; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-muted); margin-bottom: 7px; }
  .form-control { width: 100%; background: var(--bg-base); border: 1.5px solid var(--border); border-radius: 10px; padding: 11px 14px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; color: var(--text-main); outline: none; transition: border-color .2s, box-shadow .2s; box-sizing: border-box; }
  .form-control::placeholder { color: #A3B9AC; }
  .form-control:focus { border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,0.12); background: #fff; }

  /* ── Lokasi ── */
  .loc-wrap { position: relative; margin-bottom: 12px; }
  .loc-wrap:last-child { margin-bottom: 0; }
  .loc-badge { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; color: #fff; z-index: 1; pointer-events: none; }
  .loc-badge.green { background: #16A34A; }
  .loc-badge.red   { background: #DC2626; }
  .loc-wrap .form-control { padding-left: 44px; padding-right: 36px; }
  .loc-clear { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: #F1F5F9; border: none; border-radius: 50%; width: 22px; height: 22px; font-size: 11px; color: #64748B; cursor: pointer; display: none; align-items: center; justify-content: center; }
  .loc-wrap .form-control:not(:placeholder-shown) ~ .loc-clear { display: flex; }

  .autocomplete-list { position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border: 1.5px solid var(--border); border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.12); z-index: 9999; max-height: 220px; overflow-y: auto; display: none; }
  .autocomplete-list.open { display: block; }
  .ac-item { padding: 10px 14px; font-size: 13px; cursor: pointer; display: flex; align-items: flex-start; gap: 10px; border-bottom: 1px solid #F1F5F9; transition: background .1s; }
  .ac-item:last-child { border-bottom: none; }
  .ac-item:hover, .ac-item.active { background: #F0FDF4; }
  .ac-icon { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
  .ac-main { font-weight: 600; color: var(--text-main); line-height: 1.3; }
  .ac-sub  { font-size: 11px; color: var(--text-muted); }
  .ac-loading { padding: 14px; text-align: center; font-size: 13px; color: var(--text-muted); }

  .loc-connector { display: flex; align-items: center; gap: 10px; padding: 4px 0 4px 21px; margin: -4px 0; }
  .loc-connector-line { width: 2px; height: 20px; background: repeating-linear-gradient(to bottom, #CBD5E1 0, #CBD5E1 4px, transparent 4px, transparent 8px); margin-left: 10px; }

  /* ── Catatan Lokasi ── */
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

  /* ── Peta ── */
  #mapBox { width: 100%; height: 240px; border-radius: 12px; border: 1.5px solid var(--border); margin-top: 16px; display: none; overflow: hidden; position: relative; z-index: 0; }
  #mapBox.show { display: block; }

  .distance-card { background: linear-gradient(135deg, #F0FDF4, #DCFCE7); border: 1.5px solid #86EFAC; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 14px; margin-top: 14px; display: none; }
  .distance-card.show { display: flex; }
  .dist-icon { font-size: 26px; flex-shrink: 0; }
  .dist-km   { font-size: 20px; font-weight: 800; color: var(--green-700); }
  .dist-dur  { font-size: 13px; font-weight: 600; color: #2563EB; }
  .dist-sep  { color: var(--text-muted); margin: 0 4px; }
  .dist-sub  { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }
  .dist-placeholder { background: var(--bg-base); border: 1.5px solid var(--border); border-radius: 12px; padding: 14px 16px; font-size: 13px; color: var(--text-muted); font-style: italic; display: flex; align-items: center; gap: 10px; margin-top: 14px; }

  /* ── Kendaraan ── */
  .vehicle-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .vehicle-opt   { display: none; }
  .vehicle-label { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 12px; border: 1.5px solid var(--border); background: var(--bg-base); cursor: pointer; transition: all .2s; }
  .vehicle-opt:checked + .vehicle-label { border-color: var(--green-500); background: #F0FDF4; box-shadow: 0 0 0 3px rgba(34,197,94,0.10); }
  .vehicle-icon  { font-size: 24px; }
  .vehicle-name  { font-size: 13px; font-weight: 700; color: var(--text-main); }
  .vehicle-price { font-size: 11px; color: var(--text-muted); }

  /* ── Penumpang + Tipe Mobil ── */
  .passenger-section {
    margin-top: 16px; padding-top: 16px;
    border-top: 1.5px solid var(--border);
    display: none;
  }
  .passenger-section.show { display: block; }

  /* Row utama: counter + tipe mobil berdampingan */
  .pax-car-row {
    display: flex; align-items: flex-start; gap: 20px; flex-wrap: wrap;
  }

  .pax-col { flex: 0 0 auto; }
  .car-col { flex: 1; min-width: 180px; }

  .passenger-counter {
    display: flex; align-items: center; gap: 0;
    border: 1.5px solid var(--border); border-radius: 12px;
    overflow: hidden; width: fit-content;
  }
  .pax-btn {
    width: 44px; height: 44px; border: none; background: var(--bg-base);
    font-size: 18px; font-weight: 700; color: var(--text-main);
    cursor: pointer; transition: background .15s;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .pax-btn:hover:not(:disabled) { background: #E2E8F0; }
  .pax-btn:disabled { opacity: .35; cursor: not-allowed; }
  .pax-display {
    min-width: 64px; height: 44px; display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    border-left: 1.5px solid var(--border);
    border-right: 1.5px solid var(--border);
    background: #fff;
  }
  .pax-number { font-size: 18px; font-weight: 800; color: var(--text-main); line-height: 1; }
  .pax-label  { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--text-muted); margin-top: 2px; }

  /* Kapasitas info badge */
  .pax-capacity-info {
    display: inline-flex; align-items: center; gap: 6px;
    margin-top: 8px; padding: 5px 11px; border-radius: 999px;
    font-size: 11.5px; font-weight: 600;
    background: #EFF6FF; border: 1.5px solid #BFDBFE; color: #1D4ED8;
    transition: all .2s;
  }
  .pax-capacity-info.over { background: #FFF7ED; border-color: #FED7AA; color: #C2410C; }

  /* ── Tipe Mobil ── */
  .car-type-label {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .6px; color: var(--text-muted); margin-bottom: 8px;
  }
  .car-type-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
  .car-type-opt  { display: none; }
  .car-type-card {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    padding: 10px 8px; border-radius: 11px;
    border: 1.5px solid var(--border); background: var(--bg-base);
    cursor: pointer; transition: all .2s; text-align: center;
  }
  .car-type-opt:checked + .car-type-card {
    border-color: var(--green-500); background: #F0FDF4;
    box-shadow: 0 0 0 3px rgba(34,197,94,0.10);
  }
  .car-type-icon  { font-size: 22px; line-height: 1; }
  .car-type-name  { font-size: 12.5px; font-weight: 700; color: var(--text-main); }
  .car-type-sub   { font-size: 10.5px; color: var(--text-muted); line-height: 1.3; }
  .car-type-badge {
    margin-top: 3px; font-size: 10px; font-weight: 700;
    background: #DCFCE7; color: var(--green-700,#15803d);
    border-radius: 999px; padding: 2px 8px; display: inline-block;
  }
  .car-type-badge.xl { background: #EDE9FE; color: #6D28D9; }

  /* Warning & surcharge box */
  .pax-warning {
    display: none; margin-top: 12px;
    background: #FFF7ED; border: 1.5px solid #FED7AA;
    border-radius: 10px; padding: 10px 14px;
    font-size: 12.5px; font-weight: 600; color: #C2410C;
    align-items: center; gap: 8px;
  }
  .pax-warning.show { display: flex; }

  .pax-surcharge {
    display: none; margin-top: 8px;
    background: #FFFBEB; border: 1.5px solid #FDE68A;
    border-radius: 10px; padding: 10px 14px;
    font-size: 12.5px; color: #92400E;
    align-items: center; gap: 8px;
  }
  .pax-surcharge.show { display: flex; }

  /* Motor — tidak ada pilihan penumpang (1 orang) */
  .motor-info {
    margin-top: 14px; padding: 10px 14px; border-radius: 10px;
    background: var(--bg-base); border: 1.5px solid var(--border);
    font-size: 12.5px; color: var(--text-muted);
    display: none; align-items: center; gap: 8px;
  }
  .motor-info.show { display: flex; }

  /* ── Pembayaran ── */
  .payment-info { margin-top: 14px; padding: 11px 14px; border-radius: 10px; background: var(--bg-base); border: 1.5px solid var(--border); font-size: 12.5px; color: var(--text-muted); line-height: 1.5; }

  /* ── Voucher ── */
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

  /* ── Price box ── */
  .price-box { background: linear-gradient(135deg, var(--green-600), var(--green-800)); border-radius: var(--radius); padding: 20px 24px; color: #fff; display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
  .price-label { font-size: 12px; opacity: .75; font-weight: 600; margin-bottom: 4px; }
  .price-orig  { font-size: 13px; opacity: .65; text-decoration: line-through; margin-bottom: 2px; display: none; }
  .price-value { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }
  .price-note  { font-size: 11px; opacity: .65; margin-top: 3px; }
  .discount-badge { display: none; margin-top: 6px; background: rgba(255,255,255,0.18); border-radius: 999px; padding: 4px 10px; font-size: 11px; font-weight: 700; }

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

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<div class="form-wrap">
  <div class="page-header fade-in">
    <h1>👥 Antar Orang</h1>
    <p>Pesan layanan ojek atau taksi sekarang</p>
  </div>

  @if(session('success'))
    <div class="alert-success fade-in">✅ {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert-error fade-in">❌ {{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('antar-orang.store') }}" id="antarForm">
    @csrf

    {{-- ═══════════════════════════════════════
         LOKASI
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">📍 Titik Penjemputan & Tujuan</div>
      <div class="form-body">
        <label class="form-label">Lokasi Penjemputan</label>
        <div class="loc-wrap" id="wrapPickup">
          <div class="loc-badge green">A</div>
          <input type="text" id="pickupInput" name="pickup_location" class="form-control"
            placeholder="Ketik nama tempat atau alamat..."
            value="{{ old('pickup_location') }}" autocomplete="off" required>
          <button type="button" class="loc-clear" onclick="clearLoc('pickup')">✕</button>
          <div class="autocomplete-list" id="acPickup"></div>
        </div>

        <div class="loc-note-wrap">
          <span class="loc-note-icon">📝</span>
          <textarea name="pickup_note" class="form-control"
            placeholder="Catatan detail penjemputan: nomor rumah, lantai, patokan, dll..."
            rows="1">{{ old('pickup_note') }}</textarea>
        </div>

        <div class="loc-connector"><div class="loc-connector-line"></div></div>

        <label class="form-label" style="margin-top:4px">Tujuan</label>
        <div class="loc-wrap" id="wrapDest">
          <div class="loc-badge red">B</div>
          <input type="text" id="destInput" name="destination" class="form-control"
            placeholder="Ketik nama tempat atau alamat..."
            value="{{ old('destination') }}" autocomplete="off" required>
          <button type="button" class="loc-clear" onclick="clearLoc('dest')">✕</button>
          <div class="autocomplete-list" id="acDest"></div>
        </div>

        <div class="loc-note-wrap">
          <span class="loc-note-icon">📝</span>
          <textarea name="dest_note" class="form-control"
            placeholder="Catatan detail tujuan: nomor rumah, lantai, nama gedung, patokan, dll..."
            rows="1">{{ old('dest_note') }}</textarea>
        </div>

        <div id="mapBox"></div>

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

        <input type="hidden" name="distance"   id="distanceHidden" value="{{ old('distance', 1) }}">
        <input type="hidden" name="pickup_lat" id="pickupLat"      value="">
        <input type="hidden" name="pickup_lng" id="pickupLng"      value="">
        <input type="hidden" name="dest_lat"   id="destLat"        value="">
        <input type="hidden" name="dest_lng"   id="destLng"        value="">
      </div>
    </div>

    {{-- ═══════════════════════════════════════
         KENDARAAN + PENUMPANG + TIPE MOBIL
    ════════════════════════════════════════ --}}
    <div class="form-card fade-in">
      <div class="form-card-header">🚗 Pilih Kendaraan</div>
      <div class="form-body">
        <div class="vehicle-grid">
          <div>
            <input type="radio" name="vehicle_type" id="v-motor" value="motor"
              class="vehicle-opt" {{ old('vehicle_type','motor')=='motor'?'checked':'' }}
              onchange="onVehicleChange()">
            <label for="v-motor" class="vehicle-label">
              <span class="vehicle-icon">🏍️</span>
              <div>
                <div class="vehicle-name">Motor / Ojek</div>
                <div class="vehicle-price">Rp 2.000/km · 1 penumpang</div>
              </div>
            </label>
          </div>
          <div>
            <input type="radio" name="vehicle_type" id="v-mobil" value="mobil"
              class="vehicle-opt" {{ old('vehicle_type')=='mobil'?'checked':'' }}
              onchange="onVehicleChange()">
            <label for="v-mobil" class="vehicle-label">
              <span class="vehicle-icon">🚗</span>
              <div>
                <div class="vehicle-name">Mobil / Taksi</div>
                <div class="vehicle-price">Standar Rp 5.000/km · XL Rp 7.000/km</div>
              </div>
            </label>
          </div>
        </div>

        {{-- Info motor: hanya 1 penumpang --}}
        <div class="motor-info show" id="motorInfo">
          🏍️ Motor hanya untuk <strong>1 penumpang</strong>. Pilih Mobil jika lebih dari 1 orang.
        </div>

        {{-- Seksi penumpang + tipe mobil — hanya muncul saat mobil dipilih --}}
        <div class="passenger-section" id="passengerSection">

          {{-- Baris: counter penumpang | tipe mobil --}}
          <div class="pax-car-row">

            {{-- Kolom kiri: jumlah penumpang --}}
            <div class="pax-col">
              <label class="form-label">Jumlah Penumpang</label>
              <div class="passenger-counter">
                <button type="button" class="pax-btn" id="paxMinus" onclick="changePax(-1)">−</button>
                <div class="pax-display">
                  <span class="pax-number" id="paxNumber">1</span>
                  <span class="pax-label">orang</span>
                </div>
                <button type="button" class="pax-btn" id="paxPlus" onclick="changePax(+1)">+</button>
              </div>
              <div>
                <span class="pax-capacity-info" id="paxCapInfo">
                  🪑 Maks 4 orang (Standar)
                </span>
              </div>
            </div>

            {{-- Kolom kanan: tipe mobil --}}
            <div class="car-col">
              <div class="car-type-label">Tipe Mobil</div>
              <div class="car-type-grid">

                <div>
                  <input type="radio" name="car_type" id="ct-standar" value="standar"
                    class="car-type-opt"
                    {{ old('car_type', 'standar') === 'standar' ? 'checked' : '' }}
                    onchange="onCarTypeChange()">
                  <label for="ct-standar" class="car-type-card">
                    <span class="car-type-icon">🚗</span>
                    <span class="car-type-name">Standar</span>
                    <span class="car-type-sub">Avanza, Xenia<br>dll.</span>
                    <span class="car-type-badge">Rp 5.000/km · Maks 4 org</span>
                  </label>
                </div>

                <div>
                  <input type="radio" name="car_type" id="ct-xl" value="xl"
                    class="car-type-opt"
                    {{ old('car_type') === 'xl' ? 'checked' : '' }}
                    onchange="onCarTypeChange()">
                  <label for="ct-xl" class="car-type-card">
                    <span class="car-type-icon">🚐</span>
                    <span class="car-type-name">XL / Minibus</span>
                    <span class="car-type-sub">Hiace, Elf<br>dll.</span>
                    <span class="car-type-badge xl">Rp 7.000/km · Maks 7 org</span>
                  </label>
                </div>

              </div>
            </div>
          </div>

          {{-- Peringatan & surcharge --}}
          <div class="pax-warning" id="paxWarning">
            ⚠️ <span id="paxWarningText"></span>
          </div>
          <div class="pax-surcharge" id="paxSurcharge">
            💰 <span id="paxSurchargeText"></span>
          </div>
        </div>

        {{-- Hidden fields --}}
        <input type="hidden" name="passenger_count" id="passengerCount" value="{{ old('passenger_count', 1) }}">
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
            <label for="p-cash" class="vehicle-label"><span class="vehicle-icon">💵</span>
              <div><div class="vehicle-name">Tunai</div><div class="vehicle-price">Bayar ke driver</div></div></label>
          </div>
          <div>
            <input type="radio" name="payment_method" id="p-transfer" value="transfer"
              class="vehicle-opt" {{ old('payment_method')=='transfer'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-transfer" class="vehicle-label"><span class="vehicle-icon">🏦</span>
              <div><div class="vehicle-name">Transfer Bank</div><div class="vehicle-price">BRI, BCA, Mandiri</div></div></label>
          </div>
          <div>
            <input type="radio" name="payment_method" id="p-ewallet" value="ewallet"
              class="vehicle-opt" {{ old('payment_method')=='ewallet'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-ewallet" class="vehicle-label"><span class="vehicle-icon">📱</span>
              <div><div class="vehicle-name">E-Wallet</div><div class="vehicle-price">GoPay, OVO, DANA</div></div></label>
          </div>
          <div>
            <input type="radio" name="payment_method" id="p-qris" value="qris"
              class="vehicle-opt" {{ old('payment_method')=='qris'?'checked':'' }} onchange="updatePaymentInfo()">
            <label for="p-qris" class="vehicle-label"><span class="vehicle-icon">⬛</span>
              <div><div class="vehicle-name">QRIS</div><div class="vehicle-price">Scan & bayar</div></div></label>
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
      </div>
      <div style="font-size:40px;opacity:.25">💰</div>
    </div>

    <button type="submit" class="btn-submit fade-in" id="submitBtn" disabled>
      🚀 Pesan Sekarang
    </button>
  </form>
</div>

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ══════════════════════════════════════════
// KONFIGURASI
// ══════════════════════════════════════════
const PAX_MAX_STANDAR  = 4;
const PAX_MAX_XL       = 7;
const PAX_SURCHARGE_RP = 10000;  // Rp per orang di atas batas
const PAX_ABSOLUTE_MAX = 10;
const RATE_MOTOR       = 2000;
const RATE_STANDAR     = 5000;
const RATE_XL          = 7000;

// ══════════════════════════════════════════
// DATA VOUCHER
// ══════════════════════════════════════════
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

// ══════════════════════════════════════════
// STATE
// ══════════════════════════════════════════
let appliedVoucher = null;
let distanceKm     = 0;
let passengerCount = parseInt('{{ old("passenger_count", 1) }}') || 1;
let pickupCoord    = null;
let destCoord      = null;
let map, markerPickup, markerDest, routeLayer;
let acTimer        = {};

// ══════════════════════════════════════════
// HELPERS
// ══════════════════════════════════════════
function getCarType() {
  const el = document.querySelector('input[name="car_type"]:checked');
  return el ? el.value : 'standar';
}
function getPaxMax() {
  return getCarType() === 'xl' ? PAX_MAX_XL : PAX_MAX_STANDAR;
}
function getRate(isMobil) {
  if (!isMobil) return RATE_MOTOR;
  return getCarType() === 'xl' ? RATE_XL : RATE_STANDAR;
}

// ══════════════════════════════════════════
// INIT PETA
// ══════════════════════════════════════════
function initMap() {
  map = L.map('mapBox', { zoomControl: true, attributionControl: false })
    .setView([-7.7956, 110.3695], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
  window.iconGreen = L.divIcon({
    html: '<div style="background:#16A34A;width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.25)"></div>',
    iconSize:[28,28], iconAnchor:[14,28], className:''
  });
  window.iconRed = L.divIcon({
    html: '<div style="background:#DC2626;width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.25)"></div>',
    iconSize:[28,28], iconAnchor:[14,28], className:''
  });
}
document.addEventListener('DOMContentLoaded', initMap);

// ══════════════════════════════════════════
// GANTI KENDARAAN
// ══════════════════════════════════════════
function onVehicleChange() {
  const isMobil = document.getElementById('v-mobil').checked;

  document.getElementById('passengerSection').classList.toggle('show', isMobil);
  document.getElementById('motorInfo').classList.toggle('show', !isMobil);

  if (!isMobil) {
    passengerCount = 1;
    syncPaxUI();
  }

  updatePrice();
}

// ══════════════════════════════════════════
// GANTI TIPE MOBIL
// ══════════════════════════════════════════
function onCarTypeChange() {
  const max = getPaxMax();
  // Jika penumpang saat ini melebihi batas tipe baru, clamp
  if (passengerCount > max) {
    passengerCount = max;
  }
  syncPaxUI();
  updatePrice();
}

// ══════════════════════════════════════════
// COUNTER PENUMPANG
// ══════════════════════════════════════════
function changePax(delta) {
  const next = passengerCount + delta;
  if (next < 1 || next > PAX_ABSOLUTE_MAX) return;
  passengerCount = next;
  syncPaxUI();
  updatePrice();
}

function syncPaxUI() {
  const isMobil  = document.getElementById('v-mobil').checked;
  const carType  = getCarType();
  const maxNorm  = getPaxMax();
  const over     = isMobil && passengerCount > maxNorm;
  const extra    = over ? passengerCount - maxNorm : 0;
  const extraRp  = extra * PAX_SURCHARGE_RP;

  // Angka & hidden
  document.getElementById('paxNumber').textContent  = passengerCount;
  document.getElementById('passengerCount').value   = passengerCount;

  // Tombol
  document.getElementById('paxMinus').disabled = passengerCount <= 1;
  document.getElementById('paxPlus').disabled  = passengerCount >= PAX_ABSOLUTE_MAX;

  // Badge kapasitas
  const capInfo = document.getElementById('paxCapInfo');
  if (over) {
    capInfo.textContent = `⚠️ Melebihi kapasitas (maks ${maxNorm} orang)`;
    capInfo.classList.add('over');
  } else {
    const label = carType === 'xl' ? 'XL' : 'Standar';
    capInfo.textContent = `🪑 Maks ${maxNorm} orang (${label})`;
    capInfo.classList.remove('over');
  }

  // Warning & surcharge
  const warnEl      = document.getElementById('paxWarning');
  const surchargeEl = document.getElementById('paxSurcharge');

  if (over) {
    document.getElementById('paxWarningText').textContent =
      `${passengerCount} penumpang melebihi kapasitas normal (maks ${maxNorm}). Kelebihan ${extra} orang dikenakan biaya tambahan.`;
    warnEl.classList.add('show');
    document.getElementById('paxSurchargeText').textContent =
      `Biaya tambahan: ${extra} orang × Rp 10.000 = Rp ${extraRp.toLocaleString('id-ID')}`;
    surchargeEl.classList.add('show');
  } else {
    warnEl.classList.remove('show');
    surchargeEl.classList.remove('show');
  }
}

// ══════════════════════════════════════════
// AUTOCOMPLETE
// ══════════════════════════════════════════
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
    if (!input.contains(e.target) && !list.contains(e.target)) list.classList.remove('open');
  });
  input.addEventListener('keydown', e => {
    const items  = list.querySelectorAll('.ac-item');
    const active = list.querySelector('.ac-item.active');
    if (e.key==='ArrowDown') { e.preventDefault(); const n=active?active.nextElementSibling:items[0]; if(n){active&&active.classList.remove('active');n.classList.add('active');} }
    else if (e.key==='ArrowUp') { e.preventDefault(); const p=active?active.previousElementSibling:items[items.length-1]; if(p){active&&active.classList.remove('active');p.classList.add('active');} }
    else if (e.key==='Enter') { e.preventDefault(); if(active) active.click(); }
    else if (e.key==='Escape') { list.classList.remove('open'); }
  });
}

async function searchPlace(query, list, type) {
  list.innerHTML = '<div class="ac-loading"><span class="spinner"></span> Mencari...</div>';
  list.classList.add('open');
  try {
    const url = `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(query+' Indonesia')}&format=json&limit=6&addressdetails=1&countrycodes=id&accept-language=id`;
    const res  = await fetch(url, { headers: {'Accept-Language':'id'} });
    const data = await res.json();
    if (!data.length) { list.innerHTML = '<div class="ac-loading">Lokasi tidak ditemukan</div>'; return; }
    list.innerHTML = '';
    data.forEach(place => {
      const name    = place.display_name.split(',')[0];
      const subname = place.display_name.split(',').slice(1,3).join(',').trim();
      const icon    = getPlaceIcon(place.type, place.class);
      const item    = document.createElement('div');
      item.className = 'ac-item';
      item.innerHTML = `<span class="ac-icon">${icon}</span><div><div class="ac-main">${name}</div><div class="ac-sub">${subname}</div></div>`;
      item.addEventListener('click', () => {
        selectPlace(type, { lat: parseFloat(place.lat), lng: parseFloat(place.lon), label: place.display_name },
          place.display_name.split(',').slice(0,2).join(',').trim());
        list.classList.remove('open');
      });
      list.appendChild(item);
    });
  } catch { list.innerHTML = '<div class="ac-loading">⚠️ Gagal memuat. Cek koneksi.</div>'; }
}

function getPlaceIcon(type, cls) {
  const m = {restaurant:'🍽️',cafe:'☕',school:'🏫',hospital:'🏥',hotel:'🏨',supermarket:'🛒',bank:'🏦',mosque:'🕌',church:'⛪',park:'🌳',pharmacy:'💊',fuel:'⛽',bus_stop:'🚌',station:'🚉'};
  return m[type] || (cls==='highway'?'🛣️':'📍');
}

// ══════════════════════════════════════════
// PILIH LOKASI
// ══════════════════════════════════════════
function selectPlace(type, coord, label) {
  if (type === 'pickup') {
    pickupCoord = coord;
    document.getElementById('pickupInput').value = label;
    document.getElementById('pickupLat').value   = coord.lat;
    document.getElementById('pickupLng').value   = coord.lng;
    if (markerPickup) map.removeLayer(markerPickup);
    markerPickup = L.marker([coord.lat, coord.lng], { icon: iconGreen }).addTo(map)
      .bindPopup('🟢 <b>Penjemputan</b><br>' + label);
  } else {
    destCoord = coord;
    document.getElementById('destInput').value = label;
    document.getElementById('destLat').value   = coord.lat;
    document.getElementById('destLng').value   = coord.lng;
    if (markerDest) map.removeLayer(markerDest);
    markerDest = L.marker([coord.lat, coord.lng], { icon: iconRed }).addTo(map)
      .bindPopup('🔴 <b>Tujuan</b><br>' + label);
  }
  document.getElementById('mapBox').classList.add('show');
  setTimeout(() => map.invalidateSize(), 100);
  if (pickupCoord && destCoord) {
    calcRoute();
    map.fitBounds([[pickupCoord.lat,pickupCoord.lng],[destCoord.lat,destCoord.lng]], { padding:[40,40] });
  } else {
    map.setView([coord.lat, coord.lng], 15);
  }
}

function clearLoc(type) {
  if (type==='pickup') {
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

// ══════════════════════════════════════════
// RUTE OSRM
// ══════════════════════════════════════════
async function calcRoute() {
  if (!pickupCoord || !destCoord) return;
  document.getElementById('distPlaceholder').innerHTML = '<span class="spinner"></span> Menghitung rute...';
  document.getElementById('distPlaceholder').style.display = 'flex';
  document.getElementById('distCard').classList.remove('show');
  try {
    const url = `https://router.project-osrm.org/route/v1/driving/${pickupCoord.lng},${pickupCoord.lat};${destCoord.lng},${destCoord.lat}?overview=full&geometries=geojson`;
    const res  = await fetch(url);
    const data = await res.json();
    if (data.code !== 'Ok' || !data.routes.length) {
      document.getElementById('distPlaceholder').textContent = '❌ Rute tidak ditemukan.';
      distanceKm = 0; updatePrice(); return;
    }
    const route   = data.routes[0];
    distanceKm    = Math.ceil(route.distance / 100) / 10;
    const menit   = Math.ceil(route.duration / 60);
    const durText = menit >= 60 ? Math.floor(menit/60)+' jam '+(menit%60)+' menit' : menit+' menit';
    if (routeLayer) map.removeLayer(routeLayer);
    routeLayer = L.geoJSON(route.geometry, { style:{color:'#16A34A',weight:5,opacity:.85} }).addTo(map);
    document.getElementById('distPlaceholder').style.display = 'none';
    document.getElementById('distCard').classList.add('show');
    document.getElementById('distKm').textContent  = distanceKm + ' km';
    document.getElementById('distDur').textContent = '~' + durText;
    document.getElementById('distSub').textContent = pickupCoord.label.split(',')[0] + ' → ' + destCoord.label.split(',')[0];
    document.getElementById('distanceHidden').value = distanceKm;
    updatePrice();
  } catch {
    document.getElementById('distPlaceholder').textContent = '⚠️ Gagal menghitung rute. Cek koneksi.';
    distanceKm = 0; updatePrice();
  }
}

// ══════════════════════════════════════════
// KALKULASI HARGA
// ══════════════════════════════════════════
function updatePrice() {
  const isMobil  = document.getElementById('v-mobil').checked;
  const carType  = getCarType();
  const km       = distanceKm;
  const rate     = getRate(isMobil);
  const btn      = document.getElementById('submitBtn');

  const pax      = isMobil ? passengerCount : 1;
  const maxNorm  = getPaxMax();
  const extraPax = isMobil && pax > maxNorm ? pax - maxNorm : 0;
  const paxRp    = extraPax * PAX_SURCHARGE_RP;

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

  const baseKm = Math.round(km * rate);
  const base   = baseKm + paxRp;
  let final = base, disc = 0;

  if (appliedVoucher) {
    if (base < appliedVoucher.min_order) {
      showVoucherStatus('error','⚠️ Voucher berlaku min. Rp '+appliedVoucher.min_order.toLocaleString('id-ID'));
      clearVoucher(); return;
    }
    disc  = appliedVoucher.discount_type==='persen'
      ? Math.round(base*appliedVoucher.discount_value/100)
      : Math.min(appliedVoucher.discount_value, base);
    final = base - disc;
  }

  document.getElementById('priceDisplay').textContent = 'Rp ' + final.toLocaleString('id-ID');

  // Info harga
  const rateLabel = isMobil
    ? (carType === 'xl' ? 'Rp 7.000/km' : 'Rp 5.000/km')
    : 'Rp 2.000/km';
  let noteArr = [`${km} km × ${rateLabel}`];
  if (isMobil) noteArr.push(`👥 ${pax} penumpang · ${carType === 'xl' ? 'XL' : 'Standar'}`);
  if (paxRp > 0) noteArr.push(`+Rp ${paxRp.toLocaleString('id-ID')} (kelebihan penumpang)`);
  document.getElementById('priceNote').textContent = noteArr.join(' · ');

  if (appliedVoucher && disc > 0) {
    document.getElementById('priceOrig').textContent       = 'Rp ' + base.toLocaleString('id-ID');
    document.getElementById('priceOrig').style.display     = 'block';
    document.getElementById('discountBadge').textContent   = labelDiskon(appliedVoucher)+' (−Rp '+disc.toLocaleString('id-ID')+')';
    document.getElementById('discountBadge').style.display = 'inline-block';
  } else {
    document.getElementById('priceOrig').style.display     = 'none';
    document.getElementById('discountBadge').style.display = 'none';
  }

  document.getElementById('discountAmount').value = disc;
  document.getElementById('finalPrice').value     = final;
}

function labelDiskon(v) {
  return v.discount_type==='persen'
    ? 'Diskon '+v.discount_value+'%'
    : 'Potongan Rp '+v.discount_value.toLocaleString('id-ID');
}

// ══════════════════════════════════════════
// PAYMENT INFO
// ══════════════════════════════════════════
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

// ══════════════════════════════════════════
// VOUCHER
// ══════════════════════════════════════════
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
  if (v.sisa_kuota <= 0) { clearVoucher(); showVoucherStatus('error','❌ Kuota habis.'); return; }
  appliedVoucher = {...v, code};
  document.getElementById('voucherCode').value = code;
  document.querySelectorAll('.voucher-chip').forEach(c =>
    c.classList.toggle('active', c.childNodes[0]?.textContent?.trim() === code));
  showVoucherStatus('success','✅ '+labelDiskon(appliedVoucher)+' diterapkan!'+(v.sisa_kuota<5?' (Sisa '+v.sisa_kuota+')':''));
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

// ══════════════════════════════════════════
// INIT
// ══════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
  setupAutocomplete('pickupInput', 'acPickup', 'pickup');
  setupAutocomplete('destInput',   'acDest',   'dest');

  const oldCode = document.getElementById('voucherCode').value;
  if (oldCode && VOUCHERS[oldCode]) {
    document.getElementById('voucherInput').value = oldCode;
    appliedVoucher = {...VOUCHERS[oldCode], code: oldCode};
  }

  onVehicleChange();
  syncPaxUI();
});
</script>
@endsection
@endsection