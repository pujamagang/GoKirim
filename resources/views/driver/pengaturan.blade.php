@extends('layouts.driver')
@section('page_title', 'Pengaturan')
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@600&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; }

:root {
  --green-50:  #F0FDF4;
  --green-100: #DCFCE7;
  --green-400: #4ADE80;
  --green-500: #22C55E;
  --green-600: #16A34A;
  --green-700: #15803D;
  --green-800: #166534;
  --green-900: #14532D;
  --red-600:   #DC2626;
  --text-main:  #0F172A;
  --text-muted: #94A3B8;
  --border:     #E2E8F0;
  --bg-base:    #F8FAFC;
  --radius:     14px;
  --shadow-sm:  0 1px 3px rgba(0,0,0,.07);
  --shadow-md:  0 4px 16px rgba(0,0,0,.09);
}

.page-header { margin-bottom: 24px; }
.page-header h1 {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 22px; font-weight: 800;
  letter-spacing: -0.5px; color: var(--text-main);
}
.page-header p { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

.settings-grid {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 22px;
  max-width: 920px;
}
@media(max-width:960px){ .settings-grid{ grid-template-columns: 1fr; } }

/* ── PROFILE CARD ── */
.profile-card {
  background: linear-gradient(165deg, var(--green-700) 0%, var(--green-900) 100%);
  border-radius: var(--radius);
  padding: 30px 20px 24px;
  text-align: center; color: #fff;
  box-shadow: var(--shadow-md);
  margin-bottom: 16px;
  position: relative; overflow: hidden;
}
.profile-card::before {
  content: ''; position: absolute;
  width: 160px; height: 160px; border-radius: 50%;
  background: rgba(255,255,255,.04);
  top: -50px; right: -40px;
}
.profile-card::after {
  content: ''; position: absolute;
  width: 100px; height: 100px; border-radius: 50%;
  background: rgba(255,255,255,.04);
  bottom: -20px; left: -20px;
}

.avatar-wrap {
  position: relative; width: 88px; height: 88px;
  margin: 0 auto 14px; z-index: 1;
}
.avatar-img {
  width: 88px; height: 88px; border-radius: 50%;
  object-fit: cover;
  border: 3.5px solid rgba(255,255,255,.35);
  box-shadow: 0 6px 20px rgba(0,0,0,.25);
  display: block;
}
.avatar-fallback {
  width: 88px; height: 88px; border-radius: 50%;
  background: linear-gradient(135deg, var(--green-400), var(--green-600));
  display: flex; align-items: center; justify-content: center;
  font-size: 32px; font-weight: 800; color: #fff;
  border: 3.5px solid rgba(255,255,255,.35);
  box-shadow: 0 6px 20px rgba(0,0,0,.25);
}
.avatar-edit-btn {
  position: absolute; bottom: 2px; right: 2px;
  width: 28px; height: 28px; border-radius: 50%;
  background: #fff; border: 2px solid var(--green-600);
  display: flex; align-items: center; justify-content: center;
  font-size: 13px; cursor: pointer;
  box-shadow: 0 2px 8px rgba(0,0,0,.2);
  transition: transform .15s, box-shadow .15s; z-index: 2;
}
.avatar-edit-btn:hover { transform: scale(1.1); box-shadow: 0 4px 12px rgba(0,0,0,.25); }

#photoInput { display: none; }

.upload-progress { display: none; margin-top: 10px; z-index: 1; position: relative; }
.upload-bar-bg { height: 4px; background: rgba(255,255,255,.2); border-radius: 100px; overflow: hidden; }
.upload-bar-fill { height: 100%; background: var(--green-400); border-radius: 100px; width: 0%; transition: width .3s ease; }
.upload-label { font-size: 11px; color: rgba(255,255,255,.6); margin-top: 4px; text-align: center; }

.profile-name  { font-size: 15px; font-weight: 800; color: #fff; margin-bottom: 4px; position: relative; z-index: 1; }
.profile-email { font-size: 12px; color: rgba(255,255,255,.55); margin-bottom: 12px; word-break: break-all; position: relative; z-index: 1; }
.profile-badge {
  display: inline-block;
  background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.25);
  color: #fff; font-size: 11.5px; font-weight: 700;
  padding: 4px 14px; border-radius: 100px; position: relative; z-index: 1;
}

.profile-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 18px; position: relative; z-index: 1; }
.profile-stat {
  background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.12);
  border-radius: 10px; padding: 10px 8px; text-align: center;
}
.profile-stat-val   { font-size: 18px; font-weight: 800; color: #fff; }
.profile-stat-label { font-size: 10px; color: rgba(255,255,255,.55); font-weight: 600; margin-top: 2px; }

/* ── NOTIF CARD ── */
.notif-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; }
.card-header {
  padding: 14px 20px; border-bottom: 1.5px solid var(--border);
  font-size: 13.5px; font-weight: 700; background: var(--bg-base);
  display: flex; align-items: center; gap: 7px; color: var(--text-main);
}
.card-body { padding: 8px 20px; }

.toggle-row { display: flex; align-items: center; justify-content: space-between; padding: 13px 0; border-bottom: 1px solid var(--border); }
.toggle-row:last-child { border-bottom: none; }
.toggle-label { font-size: 13.5px; font-weight: 600; color: var(--text-main); }
.toggle-sub   { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

.toggle { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
.toggle input { opacity: 0; width: 0; height: 0; }
.toggle-slider { position: absolute; inset: 0; background: #D1D5DB; border-radius: 100px; cursor: pointer; transition: .3s; }
.toggle-slider::before {
  content: ''; position: absolute; width: 18px; height: 18px;
  left: 3px; top: 3px; background: #fff; border-radius: 50%;
  transition: .3s; box-shadow: 0 1px 4px rgba(0,0,0,.2);
}
.toggle input:checked + .toggle-slider { background: var(--green-500); }
.toggle input:checked + .toggle-slider::before { transform: translateX(20px); }

/* ── FORM CARD ── */
.form-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 16px; }
.form-body { padding: 22px; }

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media(max-width:600px){ .form-row{ grid-template-columns: 1fr; } }

.form-group { margin-bottom: 14px; }
.form-group:last-child { margin-bottom: 0; }

.form-label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .7px; color: var(--text-muted); margin-bottom: 6px; }
.form-control {
  width: 100%; background: var(--bg-base); border: 1.5px solid var(--border);
  border-radius: 10px; padding: 11px 14px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13.5px; color: var(--text-main); outline: none;
  transition: border-color .2s, box-shadow .2s;
}
.form-control::placeholder { color: #A3B9AC; }
.form-control:focus { border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,.12); background: #fff; }
.form-control:disabled { opacity: .6; cursor: not-allowed; }

.photo-upload-row {
  display: flex; align-items: center; gap: 16px;
  padding: 16px; background: var(--bg-base);
  border: 1.5px dashed var(--border); border-radius: 12px;
  margin-bottom: 14px; cursor: pointer;
  transition: border-color .2s, background .2s;
}
.photo-upload-row:hover { border-color: var(--green-500); background: var(--green-50); }
.photo-preview-sm { width: 52px; height: 52px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border); flex-shrink: 0; }
.photo-preview-fallback {
  width: 52px; height: 52px; border-radius: 50%;
  background: linear-gradient(135deg, var(--green-400), var(--green-600));
  display: flex; align-items: center; justify-content: center;
  font-size: 20px; font-weight: 800; color: #fff; flex-shrink: 0;
}
.photo-upload-info { flex: 1; }
.photo-upload-title { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 3px; }
.photo-upload-hint  { font-size: 11.5px; color: var(--text-muted); }
.photo-upload-btn {
  font-size: 12px; font-weight: 700; color: var(--green-700);
  background: var(--green-100); border: 1.5px solid #BBF7D0;
  border-radius: 8px; padding: 6px 12px; cursor: pointer;
  white-space: nowrap; transition: background .15s;
}

.btn-save {
  display: inline-flex; align-items: center; gap: 7px;
  background: linear-gradient(135deg, var(--green-500), var(--green-700));
  color: #fff; font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 13.5px; font-weight: 700;
  padding: 11px 24px; border-radius: 10px; border: none;
  cursor: pointer; box-shadow: 0 4px 12px rgba(22,163,74,.28);
  transition: transform .2s, box-shadow .2s;
}
.btn-save:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(22,163,74,.34); }

.alert-success {
  background: var(--green-50); border: 1.5px solid var(--green-100);
  border-radius: 10px; padding: 12px 16px; margin-bottom: 20px;
  font-size: 13px; font-weight: 600; color: var(--green-700);
  display: flex; align-items: center; gap: 8px;
}
.alert-error {
  background: #FEF2F2; border: 1.5px solid #FECACA;
  border-radius: 10px; padding: 12px 16px; margin-bottom: 20px;
  font-size: 13px; font-weight: 600; color: var(--red-600);
  display: flex; align-items: center; gap: 8px;
}

.form-divider { height: 1px; background: var(--border); margin: 4px 0 16px; }

.fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .45s ease forwards; }
@keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
.fade-in:nth-child(1){ animation-delay:.04s }
.fade-in:nth-child(2){ animation-delay:.09s }
.fade-in:nth-child(3){ animation-delay:.14s }
.fade-in:nth-child(4){ animation-delay:.19s }
.fade-in:nth-child(5){ animation-delay:.24s }
</style>


{{-- Alert sukses --}}
@if(session('status') === 'profile-updated')
<div class="alert-success fade-in">✅ Profil berhasil disimpan!</div>
@endif
@if(session('status') === 'password-updated')
<div class="alert-success fade-in">🔑 Password berhasil diubah!</div>
@endif

{{-- Alert error --}}
@if($errors->any() && !$errors->hasBag('updatePassword'))
<div class="alert-error fade-in">❌ {{ $errors->first() }}</div>
@endif
@if($errors->hasBag('updatePassword'))
<div class="alert-error fade-in">❌ {{ $errors->getBag('updatePassword')->first() }}</div>
@endif

{{-- Page Header --}}
<div class="page-header fade-in">
  <h1>⚙️ Pengaturan Akun</h1>
  <p>Kelola profil dan preferensi driver Anda</p>
</div>

<div class="settings-grid">

  {{-- ══ LEFT COLUMN ══ --}}
  <div>

    {{-- PROFILE CARD --}}
    <div class="profile-card fade-in">
      <div class="avatar-wrap">
        @if(auth()->user()->photo)
          <img src="{{ asset('storage/'.auth()->user()->photo) }}"
               alt="Foto Profil" class="avatar-img" id="avatarPreviewCard">
        @else
          <div class="avatar-fallback" id="avatarFallbackCard">
            {{ strtoupper(substr(auth()->user()->name ?? 'D', 0, 1)) }}
          </div>
          <img src="" alt="" class="avatar-img" id="avatarPreviewCard" style="display:none">
        @endif
        <div class="avatar-edit-btn" onclick="document.getElementById('photoInput').click()" title="Ganti foto">
          📷
        </div>
      </div>

      <div class="upload-progress" id="uploadProgress">
        <div class="upload-bar-bg">
          <div class="upload-bar-fill" id="uploadBarFill"></div>
        </div>
        <div class="upload-label" id="uploadLabel">Mengunggah...</div>
      </div>

      <div class="profile-name">{{ auth()->user()->name ?? 'Driver' }}</div>
      <div class="profile-email">{{ auth()->user()->email }}</div>
      <span class="profile-badge">🚚 Driver</span>

      <div class="profile-stats">
        <div class="profile-stat">
          <div class="profile-stat-val">{{ $completedToday ?? 0 }}</div>
          <div class="profile-stat-label">Selesai Hari Ini</div>
        </div>
        <div class="profile-stat">
          <div class="profile-stat-val">{{ $totalCompleted ?? 0 }}</div>
          <div class="profile-stat-label">Total Order</div>
        </div>
      </div>
    </div>

    {{-- NOTIFIKASI TOGGLE --}}
    <div class="notif-card fade-in">
      <div class="card-header">🔔 Notifikasi</div>
      <div class="card-body">
        @php
          $notifPrefs = [
            ['Order baru masuk',   'Saat ada order baru untukmu',  'notif_order',  true],
            ['Chat dari customer', 'Pesan langsung dari customer', 'notif_chat',   true],
            ['Update sistem',      'Info pembaruan & pengumuman',  'notif_system', false],
          ];
        @endphp
        @foreach($notifPrefs as [$label, $sub, $name, $default])
        <div class="toggle-row">
          <div>
            <div class="toggle-label">{{ $label }}</div>
            <div class="toggle-sub">{{ $sub }}</div>
          </div>
          <label class="toggle">
            <input type="checkbox" name="{{ $name }}" {{ $default ? 'checked' : '' }}>
            <span class="toggle-slider"></span>
          </label>
        </div>
        @endforeach
      </div>
    </div>

  </div>

  {{-- ══ RIGHT COLUMN ══ --}}
  <div>

    {{-- EDIT PROFIL --}}
    <div class="form-card fade-in">
      <div class="card-header">✏️ Informasi Profil</div>
      <div class="form-body">

        {{-- Photo upload area --}}
        <div class="photo-upload-row" onclick="document.getElementById('photoInput').click()">
          @if(auth()->user()->photo)
            <img src="{{ asset('storage/'.auth()->user()->photo) }}"
                 alt="Foto" class="photo-preview-sm" id="photoPreviewSmall">
          @else
            <div class="photo-preview-fallback" id="photoFallbackSmall">
              {{ strtoupper(substr(auth()->user()->name ?? 'D', 0, 1)) }}
            </div>
            <img src="" alt="" class="photo-preview-sm" id="photoPreviewSmall" style="display:none">
          @endif
          <div class="photo-upload-info">
            <div class="photo-upload-title">Foto Profil Driver</div>
            <div class="photo-upload-hint">JPG, PNG, maks. 2MB. Klik untuk ganti.</div>
          </div>
          <span class="photo-upload-btn">📷 Pilih Foto</span>
        </div>

        {{-- Hidden file input --}}
        <input type="file" id="photoInput" name="photo" accept="image/*"
               onchange="previewAndUploadPhoto(this)">

        <div class="form-divider"></div>

        <form method="POST" action="{{ route('driver.profil.update') }}" id="profileForm">
          @csrf @method('PATCH')
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="name" class="form-control"
                     value="{{ old('name', auth()->user()->name) }}" required>
              @error('name')
                <p style="color:var(--red-600);font-size:12px;margin-top:5px">{{ $message }}</p>
              @enderror
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control"
                     value="{{ old('email', auth()->user()->email) }}" required>
              @error('email')
                <p style="color:var(--red-600);font-size:12px;margin-top:5px">{{ $message }}</p>
              @enderror
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">No. Telepon</label>
              <input type="text" name="phone" class="form-control"
                     value="{{ old('phone', auth()->user()->phone ?? '') }}"
                     placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
              <label class="form-label">Role</label>
              <input type="text" class="form-control" value="Driver 🚚" disabled>
            </div>
          </div>
          <div style="margin-top:4px">
            <button type="submit" class="btn-save">💾 Simpan Profil</button>
          </div>
        </form>
      </div>
    </div>

    {{-- GANTI PASSWORD --}}
    <div class="form-card fade-in">
      <div class="card-header">🔒 Ganti Password</div>
      <div class="form-body">
        <form method="POST" action="{{ route('driver.password.update') }}">
          @csrf @method('PUT')
          <div class="form-group">
            <label class="form-label">Password Saat Ini</label>
            <input type="password" name="current_password" class="form-control"
                   placeholder="Masukkan password saat ini">
            @error('current_password', 'updatePassword')
              <p style="color:var(--red-600);font-size:12px;margin-top:5px">{{ $message }}</p>
            @enderror
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Password Baru</label>
              <input type="password" name="password" class="form-control"
                     placeholder="Min. 8 karakter" id="pwNew">
              @error('password', 'updatePassword')
                <p style="color:var(--red-600);font-size:12px;margin-top:5px">{{ $message }}</p>
              @enderror
            </div>
            <div class="form-group">
              <label class="form-label">Konfirmasi Password</label>
              <input type="password" name="password_confirmation" class="form-control"
                     placeholder="Ulangi password baru">
            </div>
          </div>

          {{-- Password strength --}}
          <div id="strengthWrap" style="display:none;margin-bottom:14px">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
              <span style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px">Kekuatan</span>
              <span id="strengthLabel" style="font-size:11px;font-weight:700"></span>
            </div>
            <div style="height:4px;background:var(--border);border-radius:100px;overflow:hidden">
              <div id="strengthBar" style="height:100%;border-radius:100px;transition:width .3s,background .3s;width:0%"></div>
            </div>
          </div>

          <button type="submit" class="btn-save">🔑 Ubah Password</button>
        </form>
      </div>
    </div>

  </div>
</div>


<script>
/* ── PHOTO PREVIEW + UPLOAD ── */
function previewAndUploadPhoto(input) {
  if (!input.files || !input.files[0]) return;
  const file = input.files[0];

  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran foto maksimal 2MB.');
    input.value = '';
    return;
  }

  /* Preview lokal */
  const reader = new FileReader();
  reader.onload = e => {
    const src = e.target.result;

    const previewCard  = document.getElementById('avatarPreviewCard');
    const fallbackCard = document.getElementById('avatarFallbackCard');
    if (previewCard) { previewCard.src = src; previewCard.style.display = 'block'; }
    if (fallbackCard) fallbackCard.style.display = 'none';

    const previewSmall  = document.getElementById('photoPreviewSmall');
    const fallbackSmall = document.getElementById('photoFallbackSmall');
    if (previewSmall) { previewSmall.src = src; previewSmall.style.display = 'block'; }
    if (fallbackSmall) fallbackSmall.style.display = 'none';
  };
  reader.readAsDataURL(file);

  /* AJAX upload */
  const formData = new FormData();
  formData.append('photo', file);
  formData.append('_token', document.querySelector('meta[name=csrf-token]').content);

  const progress = document.getElementById('uploadProgress');
  const bar      = document.getElementById('uploadBarFill');
  const label    = document.getElementById('uploadLabel');

  progress.style.display = 'block';
  bar.style.width = '0%';
  label.textContent = 'Mengunggah...';

  const xhr = new XMLHttpRequest();
  xhr.open('POST', '{{ route("driver.photo.update") }}');

  xhr.upload.onprogress = e => {
    if (e.lengthComputable) {
      const pct = Math.round(e.loaded / e.total * 100);
      bar.style.width = pct + '%';
      label.textContent = 'Mengunggah ' + pct + '%...';
    }
  };

  xhr.onload = () => {
    if (xhr.status === 200) {
      bar.style.width = '100%';
      label.textContent = '✅ Foto berhasil disimpan!';
      setTimeout(() => { progress.style.display = 'none'; }, 2500);
    } else {
      label.textContent = '❌ Gagal mengunggah (status ' + xhr.status + ')';
    }
  };

  xhr.onerror = () => { label.textContent = '❌ Koneksi error.'; };

  xhr.send(formData);
}

/* ── PASSWORD STRENGTH ── */
document.getElementById('pwNew')?.addEventListener('input', function () {
  const val  = this.value;
  const wrap = document.getElementById('strengthWrap');
  const bar  = document.getElementById('strengthBar');
  const lbl  = document.getElementById('strengthLabel');

  if (!val) { wrap.style.display = 'none'; return; }
  wrap.style.display = 'block';

  let score = 0;
  if (val.length >= 8)          score++;
  if (/[A-Z]/.test(val))        score++;
  if (/[0-9]/.test(val))        score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const levels = [
    { pct:'25%', bg:'#EF4444', text:'Lemah',       color:'#DC2626' },
    { pct:'50%', bg:'#F59E0B', text:'Sedang',      color:'#B45309' },
    { pct:'75%', bg:'#3B82F6', text:'Kuat',        color:'#2563EB' },
    { pct:'100%',bg:'#22C55E', text:'Sangat Kuat', color:'#16A34A' },
  ];
  const lvl = levels[Math.max(0, score - 1)];
  bar.style.width      = lvl.pct;
  bar.style.background = lvl.bg;
  lbl.textContent      = lvl.text;
  lbl.style.color      = lvl.color;
});
</script>
@endsection