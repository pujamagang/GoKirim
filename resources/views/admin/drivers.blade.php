@extends('layouts.admin')
@section('page_title', 'Manajemen Driver')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-50:   #F0FDF4; --green-100: #DCFCE7;
    --green-500:  #22C55E; --green-600: #16A34A;
    --green-700:  #15803D; --green-800: #166534;
    --border:     #D1F0E0; --bg-base:   #F2FBF6;
    --text-main:  #1A2E1E; --text-muted:#6B8F78;
    --shadow-sm:  0 1px 4px rgba(22,163,74,0.08);
    --shadow-md:  0 4px 20px rgba(22,163,74,0.11);
    --shadow-lg:  0 8px 32px rgba(22,163,74,0.14);
    --radius: 16px;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  .drivers-wrap { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-main); }

  .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; }
  .page-header-left h1 { font-size:24px; font-weight:800; letter-spacing:-0.4px; }
  .page-header-left p  { font-size:13px; color:var(--text-muted); margin-top:3px; }

  .btn-add {
    display:inline-flex; align-items:center; gap:7px;
    background:linear-gradient(135deg,var(--green-500),var(--green-700));
    color:#fff; font-family:'Plus Jakarta Sans',sans-serif;
    font-size:13.5px; font-weight:700; padding:10px 20px;
    border-radius:10px; border:none; cursor:pointer;
    box-shadow:0 4px 14px rgba(22,163,74,0.30);
    transition:transform .2s, box-shadow .2s;
  }
  .btn-add:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(22,163,74,0.38); }

  .stats-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px; }
  @media(max-width:768px){ .stats-grid{ grid-template-columns:1fr; } }

  .stat-card {
    background:#fff; border:1.5px solid var(--border);
    border-radius:var(--radius); padding:22px 20px;
    position:relative; overflow:hidden;
    box-shadow:var(--shadow-sm); transition:transform .2s, box-shadow .2s;
  }
  .stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-lg); }
  .stat-card::after {
    content:''; position:absolute; top:0; left:0; right:0;
    height:4px; border-radius:var(--radius) var(--radius) 0 0;
  }
  .sc-green::after { background:linear-gradient(90deg,#22C55E,#4ADE80); }
  .sc-teal::after  { background:linear-gradient(90deg,#14B8A6,#2DD4BF); }
  .sc-amber::after { background:linear-gradient(90deg,#F59E0B,#FBBF24); }

  .stat-icon { width:42px; height:42px; border-radius:11px; display:flex; align-items:center; justify-content:center; font-size:19px; margin-bottom:14px; }
  .sc-green .stat-icon { background:#DCFCE7; }
  .sc-teal  .stat-icon { background:#CCFBF1; }
  .sc-amber .stat-icon { background:#FFFBEB; }

  .stat-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:5px; }
  .stat-value { font-size:34px; font-weight:800; line-height:1; color:var(--text-main); margin-bottom:8px; }
  .stat-sub   { font-size:12px; color:var(--text-muted); }
  .stat-sub .up   { color:var(--green-600); font-weight:700; }
  .stat-sub .down { color:#EF4444; font-weight:700; }

  .toolbar { display:flex; align-items:center; gap:12px; margin-bottom:18px; flex-wrap:wrap; }
  .search-box { flex:1; min-width:220px; position:relative; }
  .search-box input {
    width:100%; background:#fff; border:1.5px solid var(--border);
    border-radius:10px; padding:10px 16px 10px 40px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px;
    color:var(--text-main); outline:none; box-shadow:var(--shadow-sm);
    transition:border-color .2s, box-shadow .2s;
  }
  .search-box input::placeholder { color:#A3B9AC; }
  .search-box input:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,0.12); }
  .search-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); font-size:15px; pointer-events:none; }

  .filter-select {
    background:#fff; border:1.5px solid var(--border); border-radius:10px;
    padding:10px 14px; font-family:'Plus Jakarta Sans',sans-serif;
    font-size:13px; font-weight:600; color:var(--text-main);
    outline:none; cursor:pointer; box-shadow:var(--shadow-sm);
  }
  .filter-select:focus { border-color:var(--green-500); }

  .table-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; }
  .table-card-header { display:flex; align-items:center; justify-content:space-between; padding:18px 22px; border-bottom:1.5px solid var(--border); }
  .table-title { font-size:14.5px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; }
  .table-count-pill { font-size:11px; font-weight:700; background:var(--green-100); color:var(--green-700); padding:3px 10px; border-radius:100px; }

  .table-wrap { overflow-x:auto; }
  table { width:100%; border-collapse:collapse; }
  thead tr th {
    padding:11px 16px; font-size:11px; font-weight:700; letter-spacing:0.8px;
    text-transform:uppercase; color:var(--text-muted); text-align:left;
    background:var(--bg-base); border-bottom:1.5px solid var(--border); white-space:nowrap;
  }
  tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#F5FDF8; }
  tbody tr td { padding:13px 16px; font-size:13.5px; color:var(--text-main); vertical-align:middle; }

  .td-driver { display:flex; align-items:center; gap:10px; }
  .driver-avatar {
    width:36px; height:36px; border-radius:50%; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:800; color:#fff; overflow:hidden;
  }
  .driver-avatar img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
  .driver-avatar .av-init {
    width:100%; height:100%;
    background:linear-gradient(135deg,var(--green-500),var(--green-800));
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:800; color:#fff;
  }
  .driver-name  { font-weight:600; font-size:13.5px; }
  .driver-email { font-size:11px; color:var(--text-muted); }

  .vehicle-badge {
    display:inline-flex; align-items:center; gap:5px;
    background:var(--green-100); color:var(--green-800);
    font-size:11.5px; font-weight:700;
    padding:3px 10px; border-radius:100px; border:1px solid var(--border);
  }
  .plate-badge {
    display:inline-block; background:#1A2E1E; color:#fff;
    font-size:11.5px; font-weight:800; padding:3px 10px;
    border-radius:6px; letter-spacing:1px; font-family:monospace;
  }
  .plate-empty { font-size:12px; color:var(--text-muted); font-style:italic; }

  .status-badge { display:inline-block; padding:4px 12px; border-radius:100px; font-size:11.5px; font-weight:700; }
  .s-aktif    { background:#F0FDF4; color:var(--green-700); border:1px solid var(--green-100); }
  .s-nonaktif { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .action-btn {
    display:inline-flex; align-items:center; justify-content:center;
    width:30px; height:30px; border-radius:8px; font-size:14px;
    text-decoration:none; transition:background .15s;
    cursor:pointer; border:none; background:transparent;
  }
  .action-btn:hover { background:var(--green-100); }
  .btn-view { color: var(--green-700); font-size:13px; font-weight:700; }

  .empty-state { text-align:center; padding:60px 20px; color:var(--text-muted); }
  .empty-state .empty-icon { font-size:48px; margin-bottom:14px; }
  .empty-state p { font-size:14px; }

  .pagination-wrap {
    display:flex; align-items:center; justify-content:space-between;
    padding:14px 22px; border-top:1.5px solid var(--border);
    font-size:12.5px; color:var(--text-muted); flex-wrap:wrap; gap:10px;
  }

  /* MODAL */
  .modal-overlay {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,0.35); backdrop-filter:blur(3px);
    z-index:999; align-items:center; justify-content:center;
  }
  .modal-overlay.active { display:flex; }
  .modal-box {
    background:#fff; border-radius:var(--radius); padding:28px;
    width:100%; max-width:480px; box-shadow:var(--shadow-lg);
    animation:modalIn .25s ease; border:1.5px solid var(--border);
    max-height:90vh; overflow-y:auto;
  }
  @keyframes modalIn { from{opacity:0;transform:scale(.96) translateY(10px);} to{opacity:1;transform:scale(1) translateY(0);} }

  .modal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:22px; }
  .modal-title  { font-size:16px; font-weight:800; color:var(--text-main); }
  .modal-close  {
    width:30px; height:30px; border-radius:8px; border:none;
    background:var(--bg-base); font-size:16px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    transition:background .15s; color:var(--text-muted);
  }
  .modal-close:hover { background:var(--green-100); }

  .form-section-label {
    font-size:10.5px; font-weight:800; text-transform:uppercase;
    letter-spacing:1px; color:var(--green-600);
    padding:10px 0 6px; border-top:1.5px solid var(--border);
    margin-top:6px; margin-bottom:4px;
  }
  .form-section-label:first-of-type { border-top:none; padding-top:0; }

  .form-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
  @media(max-width:480px){ .form-row{ grid-template-columns:1fr; } }

  .form-group { margin-bottom:14px; }
  .form-label { display:block; font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:var(--text-muted); margin-bottom:6px; }
  .form-control {
    width:100%; background:var(--bg-base); border:1.5px solid var(--border);
    border-radius:10px; padding:10px 14px;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px;
    color:var(--text-main); outline:none;
    transition:border-color .2s, box-shadow .2s;
  }
  .form-control::placeholder { color:#A3B9AC; }
  .form-control:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,0.12); background:#fff; }

  .modal-footer { display:flex; justify-content:flex-end; gap:10px; margin-top:20px; }
  .btn-cancel {
    padding:9px 18px; border-radius:9px; border:1.5px solid var(--border);
    background:var(--bg-base); font-family:'Plus Jakarta Sans',sans-serif;
    font-size:13px; font-weight:700; color:var(--text-muted); cursor:pointer;
  }
  .btn-cancel:hover { background:#E8F9EE; }
  .btn-save {
    padding:9px 20px; border-radius:9px; border:none;
    background:linear-gradient(135deg,var(--green-500),var(--green-700));
    font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700;
    color:#fff; cursor:pointer; box-shadow:0 4px 12px rgba(22,163,74,0.28);
    transition:transform .2s, box-shadow .2s;
  }
  .btn-save:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(22,163,74,0.36); }

  .alert-success {
    background:#F0FDF4; border:1.5px solid var(--green-100);
    border-radius:10px; padding:12px 16px; margin-bottom:20px;
    font-size:13px; font-weight:600; color:var(--green-700);
    display:flex; align-items:center; gap:8px;
  }

  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.04s }
  .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s }
</style>

<div class="drivers-wrap">

  @if(session('success'))
  <div class="alert-success">✅ {{ session('success') }}</div>
  @endif

  <div class="page-header">
    <div class="page-header-left">
      <h1>🚚 Manajemen Driver</h1>
      <p>Kelola semua driver pengiriman GoKirim</p>
    </div>
    <button class="btn-add" id="btn-add">+ Tambah Driver</button>
  </div>

  {{-- STATS --}}
  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">🚚</div>
      <div class="stat-label">Total Driver</div>
      <div class="stat-value">{{ $drivers->count() }}</div>
      <div class="stat-sub"><span class="up">↑ 8%</span> vs bulan lalu</div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Driver Aktif</div>
      <div class="stat-value">{{ $drivers->where('status', 1)->count() }}</div>
      <div class="stat-sub">
        <span class="up">{{ $drivers->count() > 0 ? round($drivers->where('status',1)->count() / $drivers->count() * 100) : 0 }}%</span>
        dari total driver
      </div>
    </div>
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">⛔</div>
      <div class="stat-label">Nonaktif</div>
      <div class="stat-value">{{ $drivers->where('status', 0)->count() }}</div>
      <div class="stat-sub">{{ $drivers->where('status', 0)->count() }} driver tidak bertugas</div>
    </div>
  </div>

  {{-- TOOLBAR --}}
  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari nama, email, atau plat nomor..."/>
    </div>
    <select class="filter-select" id="vehicleFilter">
      <option value="">Semua Kendaraan</option>
      <option value="motor">🏍️ Motor</option>
      <option value="mobil">🚗 Mobil</option>
      <option value="pickup">🛻 Pickup</option>
      <option value="van">🚐 Van</option>
    </select>
    <select class="filter-select" id="statusFilter">
      <option value="">Semua Status</option>
      <option value="aktif">✅ Aktif</option>
      <option value="nonaktif">⛔ Nonaktif</option>
    </select>
  </div>

  {{-- TABLE --}}
  <div class="table-card">
    <div class="table-card-header">
      <div class="table-title">
        🧑‍✈️ Daftar Driver
        <span class="table-count-pill" id="rowCount">{{ $drivers->count() }} driver</span>
      </div>
    </div>
    <div class="table-wrap">
      <table id="driversTable">
        <thead>
          <tr>
            <th>Driver</th>
            <th>Email</th>
            <th>🚘 Kendaraan</th>
            <th>🔢 Nomor Polisi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($drivers as $driver)
          <tr class="driver-row"
              data-id="{{ $driver->id }}"
              data-status="{{ $driver->status == 1 ? 'aktif' : 'nonaktif' }}"
              data-vehicle="{{ strtolower($driver->vehicle_type ?? '') }}"
              data-search="{{ strtolower($driver->name . ' ' . $driver->email . ' ' . ($driver->plate_number ?? '')) }}"
              data-name="{{ $driver->name }}"
              data-email="{{ $driver->email }}"
              data-plate="{{ strtoupper($driver->plate_number ?? '') }}">

            <td>
              <div class="td-driver">
                <div class="driver-avatar">
                  @if($driver->photo)
                    <img src="{{ asset('storage/'.$driver->photo) }}" alt="foto">
                  @else
                    <div class="av-init">{{ strtoupper(substr($driver->name, 0, 1)) }}</div>
                  @endif
                </div>
                <div>
                  <div class="driver-name">{{ $driver->name }}</div>
                  <div class="driver-email">{{ $driver->email }}</div>
                </div>
              </div>
            </td>

            <td style="font-size:13px;color:var(--text-muted)">{{ $driver->email }}</td>

            <td>
              @if($driver->vehicle_type)
                @php $vIcons = ['motor'=>'🏍️','mobil'=>'🚗','pickup'=>'🛻','van'=>'🚐']; @endphp
                <span class="vehicle-badge">
                  {{ $vIcons[strtolower($driver->vehicle_type)] ?? '🚘' }} {{ ucfirst($driver->vehicle_type) }}
                </span>
              @else
                <span class="plate-empty">—</span>
              @endif
            </td>

            <td>
              @if($driver->plate_number)
                <span class="plate-badge">{{ strtoupper($driver->plate_number) }}</span>
              @else
                <span class="plate-empty">Belum diisi</span>
              @endif
            </td>

            <td>
              @if($driver->status == 1)
                <span class="status-badge s-aktif">✅ Aktif</span>
              @else
                <span class="status-badge s-nonaktif">⛔ Nonaktif</span>
              @endif
            </td>

            <td>
              <div style="display:flex;gap:4px;align-items:center">
                {{-- Lihat Profil --}}
                <a href="{{ route('driver.profil.publik', $driver->id) }}"
                   class="action-btn" title="Lihat Profil">👁️</a>
                {{-- Edit --}}
                <button class="action-btn btn-edit" title="Edit"
                  data-id="{{ $driver->id }}"
                  data-name="{{ $driver->name }}"
                  data-email="{{ $driver->email }}"
                  data-vehicle="{{ $driver->vehicle_type ?? '' }}"
                  data-plate="{{ $driver->plate_number ?? '' }}"
                  data-status="{{ $driver->status }}">✏️</button>
                {{-- Hapus --}}
                <button class="action-btn btn-delete" title="Hapus" data-id="{{ $driver->id }}">🗑️</button>
              </div>
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <div class="empty-icon">🚗</div>
                <p>Belum ada driver yang terdaftar.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $drivers->count() }}</b> dari {{ $drivers->count() }} driver</span>
    </div>
  </div>

</div>

{{-- MODAL --}}
<div class="modal-overlay" id="modal">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="modalTitle">➕ Tambah Driver</div>
      <button class="modal-close" id="btn-close">✕</button>
    </div>
    <form id="driverForm">
      @csrf
      <input type="hidden" id="driverId">

      <div class="form-section-label">👤 Informasi Akun</div>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" id="driverName" class="form-control" placeholder="Masukkan nama driver">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" id="driverEmail" class="form-control" placeholder="email@example.com">
      </div>
      <div class="form-group">
        <label class="form-label">No. Telepon</label>
        <input type="text" id="driverPhone" class="form-control" placeholder="08xxxxxxxxxx">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" id="driverPassword" class="form-control" placeholder="Kosongkan jika tidak diubah">
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password</label>
          <input type="password" id="driverPasswordConfirm" class="form-control" placeholder="Ulangi password">
        </div>
      </div>

      <div class="form-section-label">🚘 Informasi Kendaraan</div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Jenis Kendaraan</label>
          <select id="driverVehicleType" class="form-control">
            <option value="">-- Pilih Kendaraan --</option>
            <option value="motor">🏍️ Motor</option>
            <option value="mobil">🚗 Mobil</option>
            <option value="pickup">🛻 Pickup</option>
            <option value="van">🚐 Van</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Nomor Polisi</label>
          <input type="text" id="driverPlateNumber" class="form-control"
                 placeholder="Contoh: B 1234 XYZ"
                 style="text-transform:uppercase">
        </div>
      </div>

      <div class="form-section-label">⚙️ Status Driver</div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select id="driverStatus" class="form-control">
          <option value="1">✅ Aktif</option>
          <option value="0">⛔ Nonaktif</option>
        </select>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-cancel" id="btn-cancel">Batal</button>
        <button type="submit" class="btn-save" id="btnSave">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name=csrf-token]').content;

  const modal      = document.getElementById('modal');
  const form       = document.getElementById('driverForm');
  const modalTitle = document.getElementById('modalTitle');
  const btnSave    = document.getElementById('btnSave');

  function openModal(title) { modalTitle.textContent = title; modal.classList.add('active'); }
  function closeModal() {
    modal.classList.remove('active');
    form.reset();
    document.getElementById('driverId').value = '';
  }

  document.getElementById('btn-add').onclick    = () => openModal('➕ Tambah Driver');
  document.getElementById('btn-close').onclick  = closeModal;
  document.getElementById('btn-cancel').onclick = closeModal;
  modal.addEventListener('click', e => { if(e.target === modal) closeModal(); });

  // ── SIMPAN ──
  form.onsubmit = function(e) {
    e.preventDefault();
    const id     = document.getElementById('driverId').value;
    const url    = id ? `/admin/drivers/${id}` : `/admin/drivers`;
    const method = id ? 'put' : 'post';

    btnSave.disabled = true; btnSave.textContent = 'Menyimpan...';

    axios({ method, url, data: {
      name:                  document.getElementById('driverName').value,
      email:                 document.getElementById('driverEmail').value,
      phone:                 document.getElementById('driverPhone').value,
      password:              document.getElementById('driverPassword').value,
      password_confirmation: document.getElementById('driverPasswordConfirm').value,
      vehicle_type:          document.getElementById('driverVehicleType').value,
      plate_number:          document.getElementById('driverPlateNumber').value,
      status:                document.getElementById('driverStatus').value,
    }})
    .then(() => { alert('Berhasil disimpan!'); location.reload(); })
    .catch(err => {
      const errors = err.response?.data?.errors;
      if (errors) {
        const msg = Object.values(errors).flat().join('\n');
        alert('Validasi gagal:\n' + msg);
      } else {
        alert(err.response?.data?.message || 'Gagal menyimpan');
      }
    })
    .finally(() => { btnSave.disabled = false; btnSave.textContent = '💾 Simpan'; });
  };

  // ── EDIT ──
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.onclick = function() {
      const d = this.dataset;
      document.getElementById('driverId').value          = d.id;
      document.getElementById('driverName').value        = d.name;
      document.getElementById('driverEmail').value       = d.email;
      document.getElementById('driverPhone').value       = d.phone ?? '';
      document.getElementById('driverPassword').value    = '';
      document.getElementById('driverPasswordConfirm').value = '';
      document.getElementById('driverVehicleType').value = d.vehicle;
      document.getElementById('driverPlateNumber').value = d.plate;
      document.getElementById('driverStatus').value      = d.status;
      openModal('✏️ Edit Driver');
    };
  });

  // ── DELETE ──
  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.onclick = function() {
      if (!confirm('Yakin ingin menghapus driver ini?')) return;
      axios.delete(`/admin/drivers/${this.dataset.id}`)
        .then(() => { alert('Driver berhasil dihapus'); location.reload(); })
        .catch(() => alert('Gagal menghapus driver'));
    };
  });

  // ── SEARCH & FILTER ──
  const rows = document.querySelectorAll('.driver-row');
  function filterTable() {
    const q       = document.getElementById('searchInput').value.toLowerCase();
    const status  = document.getElementById('statusFilter').value;
    const vehicle = document.getElementById('vehicleFilter').value.toLowerCase();
    let count = 0;
    rows.forEach(row => {
      const show = row.dataset.search.includes(q)
        && (!status  || row.dataset.status  === status)
        && (!vehicle || row.dataset.vehicle === vehicle);
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    document.getElementById('visibleCount').textContent = count;
    document.getElementById('rowCount').textContent     = count + ' driver';
  }
  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('statusFilter').addEventListener('change', filterTable);
  document.getElementById('vehicleFilter').addEventListener('change', filterTable);
</script>
@endsection