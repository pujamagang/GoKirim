@extends('layouts.admin')

@section('page_title', 'Promo & Voucher')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-100:#DCFCE7;--green-500:#22C55E;--green-600:#16A34A;--green-700:#15803D;--green-800:#166534;
    --border:#D1F0E0;--bg-base:#F2FBF6;--text-main:#1A2E1E;--text-muted:#6B8F78;
    --shadow-sm:0 1px 4px rgba(22,163,74,0.08);--shadow-lg:0 8px 32px rgba(22,163,74,0.14);--radius:16px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  .promo-wrap{font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main);}

  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;}
  .page-header-left h1{font-size:24px;font-weight:800;letter-spacing:-0.4px;}
  .page-header-left p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  .btn-add{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,var(--green-500),var(--green-700));color:#fff;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;padding:10px 20px;border-radius:10px;border:none;cursor:pointer;box-shadow:0 4px 14px rgba(22,163,74,.30);transition:transform .2s,box-shadow .2s;}
  .btn-add:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(22,163,74,.38);}

  /* STATS */
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:20px 18px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;}
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0;}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-teal::after{background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}
  .sc-red::after{background:linear-gradient(90deg,#EF4444,#F87171);}
  .stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;}
  .sc-green .stat-icon{background:#DCFCE7;}.sc-teal .stat-icon{background:#CCFBF1;}.sc-amber .stat-icon{background:#FFFBEB;}.sc-red .stat-icon{background:#FEF2F2;}
  .stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:5px;}
  .stat-value{font-size:28px;font-weight:800;color:var(--text-main);margin-bottom:6px;}
  .stat-sub{font-size:12px;color:var(--text-muted);}
  .stat-sub .up{color:var(--green-600);font-weight:700;}.stat-sub .down{color:#EF4444;font-weight:700;}

  /* TOOLBAR */
  .toolbar{display:flex;align-items:center;gap:12px;margin-bottom:18px;flex-wrap:wrap;}
  .search-box{flex:1;min-width:200px;position:relative;}
  .search-box input{width:100%;background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 16px 10px 40px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;box-shadow:var(--shadow-sm);transition:border-color .2s,box-shadow .2s;}
  .search-box input::placeholder{color:#A3B9AC;}
  .search-box input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);}
  .search-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:15px;pointer-events:none;}
  .filter-select{background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;color:var(--text-main);outline:none;cursor:pointer;box-shadow:var(--shadow-sm);}

  /* VOUCHER CARDS GRID */
  .voucher-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:28px;}

  .voucher-card{
    background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);
    box-shadow:var(--shadow-sm);overflow:hidden;transition:transform .2s,box-shadow .2s;
    position:relative;
  }
  .voucher-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}

  .vc-stripe{height:6px;width:100%;}
  .vc-active   .vc-stripe{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .vc-expired  .vc-stripe{background:linear-gradient(90deg,#9CA3AF,#D1D5DB);}
  .vc-habis    .vc-stripe{background:linear-gradient(90deg,#EF4444,#F87171);}

  .vc-body{padding:20px;}
  .vc-code{
    display:inline-block;
    font-size:18px;font-weight:800;letter-spacing:2px;
    color:var(--green-700);
    background:var(--green-100);
    padding:6px 16px;border-radius:8px;margin-bottom:10px;
    font-family:monospace;
  }
  .vc-expired .vc-code{color:#9CA3AF;background:#F3F4F6;}
  .vc-habis   .vc-code{color:#DC2626;background:#FEF2F2;}

  .vc-desc{font-size:13px;color:var(--text-muted);margin-bottom:14px;}

  .vc-info{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px;}
  .vc-info-item .vc-info-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);margin-bottom:3px;}
  .vc-info-item .vc-info-val  {font-size:14px;font-weight:800;color:var(--text-main);}
  .vc-info-item .vc-info-val.discount{color:var(--green-600);font-size:16px;}

  .vc-footer{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--border);}
  .vc-status{display:inline-block;padding:4px 12px;border-radius:100px;font-size:11.5px;font-weight:700;}
  .vs-aktif  {background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}
  .vs-expired{background:#F3F4F6;color:#9CA3AF;}
  .vs-habis  {background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;}

  .vc-actions{display:flex;gap:6px;}
  .action-btn{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;font-size:14px;cursor:pointer;border:none;background:transparent;transition:background .15s;}
  .action-btn:hover{background:var(--green-100);}

  /* dashed separator voucher style */
  .vc-dashed{position:absolute;top:50%;left:-8px;right:-8px;height:0;border-top:2px dashed var(--border);pointer-events:none;}

  /* MODAL */
  .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);backdrop-filter:blur(3px);z-index:999;align-items:center;justify-content:center;}
  .modal-overlay.active{display:flex;}
  .modal-box{background:#fff;border-radius:var(--radius);padding:28px;width:100%;max-width:480px;box-shadow:var(--shadow-lg);animation:modalIn .25s ease;border:1.5px solid var(--border);}
  @keyframes modalIn{from{opacity:0;transform:scale(.96) translateY(10px);}to{opacity:1;transform:scale(1) translateY(0);}}
  .modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;}
  .modal-title{font-size:16px;font-weight:800;}
  .modal-close{width:30px;height:30px;border-radius:8px;border:none;background:var(--bg-base);font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text-muted);transition:background .15s;}
  .modal-close:hover{background:var(--green-100);}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
  .form-group{margin-bottom:14px;}
  .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);margin-bottom:6px;}
  .form-control{width:100%;background:var(--bg-base);border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;transition:border-color .2s,box-shadow .2s;}
  .form-control::placeholder{color:#A3B9AC;}
  .form-control:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);background:#fff;}
  .modal-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:20px;}
  .btn-cancel{padding:9px 18px;border-radius:9px;border:1.5px solid var(--border);background:var(--bg-base);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;color:var(--text-muted);cursor:pointer;}
  .btn-cancel:hover{background:#E8F9EE;}
  .btn-save{padding:9px 20px;border-radius:9px;border:none;background:linear-gradient(135deg,var(--green-500),var(--green-700));font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(22,163,74,.28);}
  .btn-save:hover{transform:translateY(-1px);}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}.fade-in:nth-child(4){animation-delay:.16s}
</style>


<div class="promo-wrap">

  <div class="page-header">
    <div class="page-header-left">
      <h1>📣 Promo & Voucher</h1>
      <p>Kelola kode promo dan voucher diskon GoKirim</p>
    </div>
    <button class="btn-add" id="btn-add">+ Buat Voucher</button>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">🎁</div>
      <div class="stat-label">Total Voucher</div>
      <div class="stat-value">{{ $vouchers->count() }}</div>
      <div class="stat-sub"><span class="up">Aktif & Tidak Aktif</span></div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Voucher Aktif</div>
      <div class="stat-value">{{ $vouchers->where('status','aktif')->count() }}</div>
      <div class="stat-sub"><span class="up">Bisa dipakai</span></div>
    </div>
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">📊</div>
      <div class="stat-label">Total Digunakan</div>
      <div class="stat-value">{{ $vouchers->sum('used_count') }}</div>
      <div class="stat-sub"><span class="up">↑ kali pakai</span></div>
    </div>
    <div class="stat-card sc-red fade-in">
      <div class="stat-icon">⏰</div>
      <div class="stat-label">Kedaluwarsa</div>
      <div class="stat-value">{{ $vouchers->where('status','expired')->count() }}</div>
      <div class="stat-sub"><span class="down">Tidak aktif</span></div>
    </div>
  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari kode voucher..."/>
    </div>
    <select class="filter-select" id="statusFilter">
      <option value="">Semua Status</option>
      <option value="aktif">✅ Aktif</option>
      <option value="expired">⏰ Expired</option>
      <option value="habis">❌ Habis</option>
    </select>
    <select class="filter-select" id="typeFilter">
      <option value="">Semua Tipe</option>
      <option value="persen">% Persentase</option>
      <option value="nominal">Rp Nominal</option>
    </select>
  </div>

  <!-- VOUCHER CARDS -->
  <div class="voucher-grid" id="voucherGrid">
    @forelse($vouchers as $v)
    @php
      $st = strtolower($v->status);
      $vcClass = ['aktif'=>'vc-active','expired'=>'vc-expired','habis'=>'vc-habis'][$st] ?? 'vc-active';
      $vsClass = ['aktif'=>'vs-aktif','expired'=>'vs-expired','habis'=>'vs-habis'][$st] ?? 'vs-aktif';
      $vsLabel = ['aktif'=>'✅ Aktif','expired'=>'⏰ Expired','habis'=>'❌ Habis'][$st] ?? $v->status;
    @endphp
    <div class="voucher-card {{ $vcClass }} voucher-item fade-in"
         data-status="{{ $st }}"
         data-type="{{ strtolower($v->discount_type) }}"
         data-search="{{ strtolower($v->code.' '.$v->description) }}">

      <div class="vc-stripe"></div>
      <div class="vc-body">
        <div class="vc-code">{{ $v->code }}</div>
        <div class="vc-desc">{{ $v->description ?? 'Voucher diskon GoKirim' }}</div>

        <div class="vc-info">
          <div class="vc-info-item">
            <div class="vc-info-label">Diskon</div>
            <div class="vc-info-val discount">
              {{ $v->discount_type === 'persen' ? $v->discount_value.'%' : 'Rp '.number_format($v->discount_value) }}
            </div>
          </div>
          <div class="vc-info-item">
            <div class="vc-info-label">Sisa Kuota</div>
            <div class="vc-info-val">{{ $v->quota - $v->used_count }} / {{ $v->quota }}</div>
          </div>
          <div class="vc-info-item">
            <div class="vc-info-label">Berlaku Hingga</div>
            <div class="vc-info-val" style="font-size:12px;font-weight:700">{{ \Carbon\Carbon::parse($v->expired_at)->format('d M Y') }}</div>
          </div>
          <div class="vc-info-item">
            <div class="vc-info-label">Min. Transaksi</div>
            <div class="vc-info-val" style="font-size:12px">Rp {{ number_format($v->min_order ?? 0) }}</div>
          </div>
        </div>

        <div class="vc-footer">
          <span class="vc-status {{ $vsClass }}">{{ $vsLabel }}</span>
          <div class="vc-actions">
            <button class="action-btn btn-edit-v"
              data-id="{{ $v->id }}"
              data-code="{{ $v->code }}"
              data-desc="{{ $v->description }}"
              data-type="{{ $v->discount_type }}"
              data-val="{{ $v->discount_value }}"
              data-quota="{{ $v->quota }}"
              data-minorder="{{ $v->min_order }}"
              data-expired="{{ $v->expired_at }}"
              data-status="{{ $v->status }}"
              title="Edit">✏️</button>
            <button class="action-btn btn-del-v" data-id="{{ $v->id }}" title="Hapus">🗑️</button>
          </div>
        </div>
      </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--text-muted)">
      <div style="font-size:48px;margin-bottom:14px">🎟️</div>
      <p style="font-size:14px">Belum ada voucher tersedia.</p>
    </div>
    @endforelse
  </div>

</div>


<!-- MODAL -->
<div class="modal-overlay" id="modal">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="modalTitle">🎁 Buat Voucher</div>
      <button class="modal-close" id="btn-close">✕</button>
    </div>

    <input type="hidden" id="vId">

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Kode Voucher</label>
        <input type="text" id="vCode" class="form-control" placeholder="GOKRM10" style="text-transform:uppercase">
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select id="vStatus" class="form-control">
          <option value="aktif">✅ Aktif</option>
          <option value="expired">⏰ Expired</option>
          <option value="habis">❌ Habis</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Deskripsi</label>
      <input type="text" id="vDesc" class="form-control" placeholder="Diskon 10% untuk semua layanan">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Tipe Diskon</label>
        <select id="vType" class="form-control">
          <option value="persen">% Persentase</option>
          <option value="nominal">Rp Nominal</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Nilai Diskon</label>
        <input type="number" id="vVal" class="form-control" placeholder="10">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Kuota</label>
        <input type="number" id="vQuota" class="form-control" placeholder="100">
      </div>
      <div class="form-group">
        <label class="form-label">Min. Transaksi (Rp)</label>
        <input type="number" id="vMinOrder" class="form-control" placeholder="0">
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Berlaku Hingga</label>
      <input type="date" id="vExpired" class="form-control">
    </div>

    <div class="modal-footer">
      <button class="btn-cancel" id="btn-cancel">Batal</button>
      <button class="btn-save" id="btn-save">💾 Simpan</button>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

  const modal      = document.getElementById('modal');
  const modalTitle = document.getElementById('modalTitle');

  function openModal(title){ modalTitle.textContent = title; modal.classList.add('active'); }
  function closeModal(){ modal.classList.remove('active'); document.getElementById('vId').value = ''; }

  document.getElementById('btn-add').onclick    = () => { document.querySelectorAll('.form-control').forEach(el => el.value = ''); openModal('🎁 Buat Voucher'); };
  document.getElementById('btn-close').onclick  = closeModal;
  document.getElementById('btn-cancel').onclick = closeModal;
  modal.addEventListener('click', e => { if(e.target===modal) closeModal(); });

  // SAVE
  document.getElementById('btn-save').onclick = function() {
    const id = document.getElementById('vId').value;
    const url    = id ? `/admin/vouchers/${id}` : `/admin/vouchers`;
    const method = id ? 'put' : 'post';
    axios({ method, url, data: {
      code:           document.getElementById('vCode').value.toUpperCase(),
      description:    document.getElementById('vDesc').value,
      discount_type:  document.getElementById('vType').value,
      discount_value: document.getElementById('vVal').value,
      quota:          document.getElementById('vQuota').value,
      min_order:      document.getElementById('vMinOrder').value,
      expired_at:     document.getElementById('vExpired').value,
      status:         document.getElementById('vStatus').value,
    }})
    .then(() => { alert('Voucher berhasil disimpan!'); location.reload(); })
    .catch(err => alert(err.response?.data?.message || 'Gagal menyimpan voucher'));
  };

  // EDIT
  document.querySelectorAll('.btn-edit-v').forEach(btn => {
    btn.onclick = function() {
      document.getElementById('vId').value       = this.dataset.id;
      document.getElementById('vCode').value     = this.dataset.code;
      document.getElementById('vDesc').value     = this.dataset.desc;
      document.getElementById('vType').value     = this.dataset.type;
      document.getElementById('vVal').value      = this.dataset.val;
      document.getElementById('vQuota').value    = this.dataset.quota;
      document.getElementById('vMinOrder').value = this.dataset.minorder;
      document.getElementById('vExpired').value  = this.dataset.expired?.substring(0,10);
      document.getElementById('vStatus').value   = this.dataset.status;
      openModal('✏️ Edit Voucher');
    };
  });

  // DELETE
  document.querySelectorAll('.btn-del-v').forEach(btn => {
    btn.onclick = function() {
      if(!confirm('Hapus voucher ini?')) return;
      axios.delete(`/admin/vouchers/${this.dataset.id}`)
        .then(() => { this.closest('.voucher-card').remove(); alert('Voucher dihapus.'); })
        .catch(() => alert('Gagal menghapus voucher'));
    };
  });

  // FILTER
  const items = document.querySelectorAll('.voucher-item');
  function filterVouchers() {
    const q      = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    const type   = document.getElementById('typeFilter').value;
    items.forEach(item => {
      const show = item.dataset.search.includes(q)
        && (!status || item.dataset.status === status)
        && (!type   || item.dataset.type   === type);
      item.style.display = show ? '' : 'none';
    });
  }
  document.getElementById('searchInput').addEventListener('input', filterVouchers);
  document.getElementById('statusFilter').addEventListener('change', filterVouchers);
  document.getElementById('typeFilter').addEventListener('change', filterVouchers);
</script>

@endsection