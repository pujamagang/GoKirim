@extends('layouts.admin')
@section('page_title', 'Kelola Penarikan Saldo')
@section('content')

<style>
  :root {
    --green-100:#DCFCE7; --green-500:#22C55E; --green-600:#16A34A;
    --green-700:#15803D; --green-800:#166534;
    --border:#D1F0E0; --bg-base:#F2FBF6;
    --text-main:#1A2E1E; --text-muted:#6B8F78;
    --shadow-sm:0 1px 4px rgba(22,163,74,0.08);
    --shadow-lg:0 8px 32px rgba(22,163,74,0.14);
    --radius:16px;
  }
  * { box-sizing:border-box; margin:0; padding:0; }
  .wrap { font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-main); }

  .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; }
  .page-header h1 { font-size:24px; font-weight:800; letter-spacing:-0.4px; }
  .page-header p  { font-size:13px; color:var(--text-muted); margin-top:3px; }

  .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
  @media(max-width:900px){ .stats-grid{ grid-template-columns:repeat(2,1fr); } }
  .stat-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); padding:18px 16px; position:relative; overflow:hidden; box-shadow:var(--shadow-sm); }
  .stat-card::after { content:''; position:absolute; top:0; left:0; right:0; height:4px; border-radius:var(--radius) var(--radius) 0 0; }
  .sc-amber::after { background:linear-gradient(90deg,#F59E0B,#FBBF24); }
  .sc-blue::after  { background:linear-gradient(90deg,#3B82F6,#60A5FA); }
  .sc-green::after { background:linear-gradient(90deg,#22C55E,#4ADE80); }
  .sc-red::after   { background:linear-gradient(90deg,#EF4444,#F87171); }
  .stat-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; margin-bottom:10px; }
  .sc-amber .stat-icon { background:#FFFBEB; }
  .sc-blue  .stat-icon { background:#EFF6FF; }
  .sc-green .stat-icon { background:#DCFCE7; }
  .sc-red   .stat-icon { background:#FEF2F2; }
  .stat-label { font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.7px; color:var(--text-muted); margin-bottom:4px; }
  .stat-value { font-size:24px; font-weight:800; color:var(--text-main); }

  .toolbar { display:flex; gap:12px; margin-bottom:18px; flex-wrap:wrap; }
  .search-box { flex:1; min-width:200px; position:relative; }
  .search-box input { width:100%; background:#fff; border:1.5px solid var(--border); border-radius:10px; padding:10px 16px 10px 40px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; color:var(--text-main); outline:none; box-shadow:var(--shadow-sm); }
  .search-box input::placeholder { color:#A3B9AC; }
  .search-box input:focus { border-color:var(--green-500); box-shadow:0 0 0 3px rgba(34,197,94,.12); }
  .search-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); font-size:14px; pointer-events:none; }
  .filter-select { background:#fff; border:1.5px solid var(--border); border-radius:10px; padding:10px 14px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:600; color:var(--text-main); outline:none; cursor:pointer; }

  .table-card { background:#fff; border:1.5px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm); overflow:hidden; }
  .table-card-header { display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1.5px solid var(--border); }
  .table-title { font-size:14px; font-weight:700; color:var(--text-main); display:flex; align-items:center; gap:8px; }
  .count-pill { font-size:11px; font-weight:700; background:var(--green-100); color:var(--green-700); padding:3px 10px; border-radius:100px; }
  .table-wrap { overflow-x:auto; }
  table { width:100%; border-collapse:collapse; }
  thead tr th { padding:10px 16px; font-size:10.5px; font-weight:700; letter-spacing:.8px; text-transform:uppercase; color:var(--text-muted); text-align:left; background:var(--bg-base); border-bottom:1.5px solid var(--border); white-space:nowrap; }
  tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  tbody tr:last-child { border-bottom:none; }
  tbody tr:hover { background:#F5FDF8; }
  tbody tr td { padding:12px 16px; font-size:13px; color:var(--text-main); vertical-align:middle; }

  .driver-cell { display:flex; align-items:center; gap:10px; }
  .driver-av { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,var(--green-500),var(--green-800)); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:800; color:#fff; flex-shrink:0; }
  .driver-name { font-weight:600; font-size:13px; }
  .driver-phone { font-size:11px; color:var(--text-muted); }

  .amount-cell { font-weight:800; font-size:14px; color:var(--green-700); }
  .bank-cell { font-size:12.5px; }
  .account-num { font-family:monospace; font-size:12px; color:var(--text-muted); margin-top:1px; }

  .status-badge { display:inline-flex; align-items:center; gap:4px; padding:4px 10px; border-radius:100px; font-size:11px; font-weight:700; }
  .sb-pending     { background:#FFFBEB; color:#D97706; border:1px solid #FDE68A; }
  .sb-approved    { background:#EFF6FF; color:#1D4ED8; border:1px solid #BFDBFE; }
  .sb-transferred { background:#F0FDF4; color:var(--green-700); border:1px solid var(--green-100); }
  .sb-rejected    { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }

  .btn-action { display:inline-flex; align-items:center; gap:4px; padding:5px 11px; border-radius:8px; font-family:'Plus Jakarta Sans',sans-serif; font-size:12px; font-weight:700; cursor:pointer; border:none; transition:all .15s; }
  .btn-approve  { background:var(--green-100); color:var(--green-700); }
  .btn-approve:hover  { background:#BBF7D0; }
  .btn-transfer { background:#EFF6FF; color:#1D4ED8; }
  .btn-transfer:hover { background:#DBEAFE; }
  .btn-reject   { background:#FEF2F2; color:#DC2626; border:1.5px solid #FECACA; }
  .btn-reject:hover   { background:#FEE2E2; }

  .pagination-wrap { display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-top:1.5px solid var(--border); font-size:12.5px; color:var(--text-muted); }

  /* MODAL */
  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; align-items:center; justify-content:center; backdrop-filter:blur(4px); }
  .modal-overlay.open { display:flex; }
  .modal-box { background:#fff; border-radius:18px; max-width:440px; width:94%; box-shadow:0 24px 72px rgba(0,0,0,.22); animation:popIn .25s cubic-bezier(.34,1.56,.64,1) forwards; overflow:hidden; }
  @keyframes popIn { from{opacity:0;transform:scale(.92) translateY(16px);}to{opacity:1;transform:scale(1) translateY(0);} }
  .modal-header { display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1.5px solid var(--border); background:var(--bg-base); }
  .modal-header h2 { font-size:15px; font-weight:800; }
  .modal-close { width:28px; height:28px; border-radius:50%; border:none; background:transparent; font-size:16px; cursor:pointer; color:var(--text-muted); }
  .modal-body { padding:20px; }
  .modal-footer { padding:14px 20px 18px; border-top:1.5px solid var(--border); display:flex; gap:8px; }

  .info-box { background:var(--bg-base); border:1.5px solid var(--border); border-radius:10px; padding:14px; margin-bottom:14px; }
  .info-row { display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px; }
  .info-row:last-child { margin-bottom:0; }
  .info-key { color:var(--text-muted); font-weight:600; }
  .info-val { font-weight:700; color:var(--text-main); }
  .info-val.big { font-size:16px; color:var(--green-700); }

  .form-group { margin-bottom:12px; }
  .form-label { font-size:12px; font-weight:700; display:block; margin-bottom:5px; }
  .form-textarea { width:100%; padding:10px 12px; border:1.5px solid var(--border); border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; outline:none; resize:none; min-height:70px; }
  .form-textarea:focus { border-color:var(--green-500); }

  .btn-modal-approve   { flex:1; padding:10px; border-radius:10px; border:none; background:linear-gradient(135deg,var(--green-500),var(--green-700)); color:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; }
  .btn-modal-transfer  { flex:1; padding:10px; border-radius:10px; border:none; background:linear-gradient(135deg,#3B82F6,#2563EB); color:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; }
  .btn-modal-reject    { flex:1; padding:10px; border-radius:10px; border:1.5px solid #FECACA; background:#FEF2F2; color:#DC2626; font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; }
  .btn-modal-close     { flex:1; padding:10px; border-radius:10px; border:1.5px solid var(--border); background:var(--bg-base); color:var(--text-muted); font-family:'Plus Jakarta Sans',sans-serif; font-size:13px; font-weight:700; cursor:pointer; }

  .alert-success { background:#F0FDF4; border:1.5px solid var(--green-100); border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:13px; font-weight:600; color:var(--green-700); display:flex; align-items:center; gap:8px; }
  .alert-error   { background:#FEF2F2; border:1.5px solid #FECACA; border-radius:10px; padding:12px 16px; margin-bottom:20px; font-size:13px; font-weight:600; color:#DC2626; display:flex; align-items:center; gap:8px; }

  .fade-in { opacity:0; transform:translateY(12px); animation:fadeUp .4s ease forwards; }
  @keyframes fadeUp { to{opacity:1;transform:translateY(0);} }
  .fade-in:nth-child(1){animation-delay:.04s}.fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}.fade-in:nth-child(4){animation-delay:.16s}
</style>

<div class="wrap">

  @if(session('success'))
    <div class="alert-success fade-in">✅ {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert-error fade-in">❌ {{ session('error') }}</div>
  @endif

  <div class="page-header">
    <div>
      <h1>💸 Kelola Penarikan Saldo</h1>
      <p>Approve dan proses permintaan penarikan dari driver</p>
    </div>
  </div>

  @php
    $pending     = $withdrawals->where('status','pending')->count();
    $approved    = $withdrawals->where('status','approved')->count();
    $transferred = $withdrawals->where('status','transferred')->count();
    $rejected    = $withdrawals->where('status','rejected')->count();
    $totalAmount = $withdrawals->whereIn('status',['approved','transferred'])->sum('amount');
  @endphp

  <div class="stats-grid">
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">⏳</div>
      <div class="stat-label">Menunggu Approve</div>
      <div class="stat-value">{{ $pending }}</div>
    </div>
    <div class="stat-card sc-blue fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Disetujui</div>
      <div class="stat-value">{{ $approved }}</div>
    </div>
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">💸</div>
      <div class="stat-label">Sudah Ditransfer</div>
      <div class="stat-value">{{ $transferred }}</div>
    </div>
    <div class="stat-card sc-red fade-in">
      <div class="stat-icon">❌</div>
      <div class="stat-label">Ditolak</div>
      <div class="stat-value">{{ $rejected }}</div>
    </div>
  </div>

  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari driver, bank, rekening...">
    </div>
    <select class="filter-select" id="statusFilter">
      <option value="">Semua Status</option>
      <option value="pending">⏳ Pending</option>
      <option value="approved">✅ Disetujui</option>
      <option value="transferred">💸 Ditransfer</option>
      <option value="rejected">❌ Ditolak</option>
    </select>
  </div>

  <div class="table-card fade-in">
    <div class="table-card-header">
      <div class="table-title">
        💸 Daftar Permintaan Penarikan
        <span class="count-pill" id="rowCount">{{ $withdrawals->count() }} permintaan</span>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Driver</th>
            <th>Jumlah</th>
            <th>Tujuan Transfer</th>
            <th>Tanggal Ajukan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($withdrawals as $wd)
          <tr class="wd-row"
              data-status="{{ $wd->status }}"
              data-search="{{ strtolower(($wd->driver->name ?? '').' '.$wd->bank_name.' '.$wd->account_number) }}">

            <td>
              <div class="driver-cell">
                <div class="driver-av">{{ strtoupper(substr($wd->driver->name ?? 'D', 0, 1)) }}</div>
                <div>
                  <div class="driver-name">{{ $wd->driver->name ?? '-' }}</div>
                  <div class="driver-phone">{{ $wd->driver->phone ?? '-' }}</div>
                </div>
              </div>
            </td>

            <td><span class="amount-cell">Rp {{ number_format($wd->amount) }}</span></td>

            <td>
              <div class="bank-cell">{{ $wd->bank_name }} · {{ $wd->account_name }}</div>
              <div class="account-num">{{ $wd->account_number }}</div>
            </td>

            <td style="font-size:12px;color:var(--text-muted);white-space:nowrap">
              {{ $wd->created_at->format('d M Y') }}<br>
              <span style="font-size:11px">{{ $wd->created_at->format('H:i') }}</span>
            </td>

            <td>
              @if($wd->status === 'pending')
                <span class="status-badge sb-pending">⏳ Pending</span>
              @elseif($wd->status === 'approved')
                <span class="status-badge sb-approved">✅ Disetujui</span>
              @elseif($wd->status === 'transferred')
                <span class="status-badge sb-transferred">💸 Ditransfer</span>
              @else
                <span class="status-badge sb-rejected">❌ Ditolak</span>
              @endif
            </td>

            <td>
              <div style="display:flex;gap:5px;flex-wrap:wrap">
                @if($wd->status === 'pending')
                  <button class="btn-action btn-approve"
                    onclick="openModal({{ $wd->id }},'{{ addslashes($wd->driver->name ?? '') }}','Rp {{ number_format($wd->amount) }}','{{ $wd->bank_name }}','{{ $wd->account_number }}','{{ $wd->account_name }}','pending')">
                    ✅ Approve
                  </button>
                  <button class="btn-action btn-reject"
                    onclick="openModal({{ $wd->id }},'{{ addslashes($wd->driver->name ?? '') }}','Rp {{ number_format($wd->amount) }}','{{ $wd->bank_name }}','{{ $wd->account_number }}','{{ $wd->account_name }}','reject')">
                    ❌ Tolak
                  </button>
                @elseif($wd->status === 'approved')
                  <button class="btn-action btn-transfer"
                    onclick="openModal({{ $wd->id }},'{{ addslashes($wd->driver->name ?? '') }}','Rp {{ number_format($wd->amount) }}','{{ $wd->bank_name }}','{{ $wd->account_number }}','{{ $wd->account_name }}','transfer')">
                    💸 Konfirmasi Transfer
                  </button>
                @else
                  <span style="font-size:12px;color:var(--text-muted)">
                    {{ $wd->processed_at?->format('d M Y') ?? '-' }}
                  </span>
                @endif
              </div>
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;padding:50px;color:var(--text-muted)">
              <div style="font-size:40px;margin-bottom:12px">💸</div>
              <p>Belum ada permintaan penarikan.</p>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $withdrawals->count() }}</b> permintaan</span>
    </div>
  </div>

</div>


{{-- MODAL AKSI --}}
<div class="modal-overlay" id="actionModal" onclick="handleOverlay(event)">
  <div class="modal-box">
    <div class="modal-header">
      <h2 id="modalTitle">Approve Penarikan</h2>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <div class="info-box">
        <div class="info-row">
          <span class="info-key">Driver</span>
          <span class="info-val" id="mDriver">-</span>
        </div>
        <div class="info-row">
          <span class="info-key">Jumlah</span>
          <span class="info-val big" id="mAmount">-</span>
        </div>
        <div class="info-row">
          <span class="info-key">Bank / Wallet</span>
          <span class="info-val" id="mBank">-</span>
        </div>
        <div class="info-row">
          <span class="info-key">No. Rekening</span>
          <span class="info-val" id="mAccNum" style="font-family:monospace">-</span>
        </div>
        <div class="info-row">
          <span class="info-key">Atas Nama</span>
          <span class="info-val" id="mAccName">-</span>
        </div>
      </div>

      <form id="actionForm" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="action" id="actionInput">
        <div class="form-group">
          <label class="form-label">Catatan untuk Driver (opsional)</label>
          <textarea name="notes" class="form-textarea" placeholder="Contoh: Transfer sudah dikirim via BRI..."></textarea>
        </div>
      </form>
    </div>
    <div class="modal-footer" id="modalFooter"></div>
  </div>
</div>


<script>
  /* ── Filter ── */
  const rows = document.querySelectorAll('.wd-row');
  function filterTable() {
    const q      = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('statusFilter').value;
    let count = 0;
    rows.forEach(row => {
      const show = row.dataset.search.includes(q) && (!status || row.dataset.status === status);
      row.style.display = show ? '' : 'none';
      if (show) count++;
    });
    document.getElementById('visibleCount').textContent = count;
    document.getElementById('rowCount').textContent = count + ' permintaan';
  }
  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('statusFilter').addEventListener('change', filterTable);

  /* ── Modal ── */
  function openModal(id, driver, amount, bank, accNum, accName, type) {
    document.getElementById('mDriver').textContent  = driver;
    document.getElementById('mAmount').textContent  = amount;
    document.getElementById('mBank').textContent    = bank;
    document.getElementById('mAccNum').textContent  = accNum;
    document.getElementById('mAccName').textContent = accName;

    const form = document.getElementById('actionForm');
    form.action = `/admin/withdrawals/${id}`;

    const footer = document.getElementById('modalFooter');

    if (type === 'pending') {
      document.getElementById('modalTitle').textContent = '✅ Approve Penarikan';
      document.getElementById('actionInput').value = 'approved';
      footer.innerHTML = `
        <button class="btn-modal-close" onclick="closeModal()">Batal</button>
        <button class="btn-modal-approve" onclick="form.submit()">✅ Setujui</button>`;
    } else if (type === 'transfer') {
      document.getElementById('modalTitle').textContent = '💸 Konfirmasi Transfer';
      document.getElementById('actionInput').value = 'transferred';
      footer.innerHTML = `
        <button class="btn-modal-close" onclick="closeModal()">Batal</button>
        <button class="btn-modal-transfer" onclick="form.submit()">💸 Konfirmasi Sudah Transfer</button>`;
    } else {
      document.getElementById('modalTitle').textContent = '❌ Tolak Penarikan';
      document.getElementById('actionInput').value = 'rejected';
      footer.innerHTML = `
        <button class="btn-modal-close" onclick="closeModal()">Batal</button>
        <button class="btn-modal-reject" onclick="form.submit()">❌ Tolak</button>`;
    }

    // Fix: form reference di footer
    footer.querySelectorAll('button[onclick*="form.submit"]').forEach(btn => {
      btn.onclick = () => document.getElementById('actionForm').submit();
    });

    document.getElementById('actionModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('actionModal').classList.remove('open');
    document.body.style.overflow = '';
  }
  function handleOverlay(e) {
    if (e.target === document.getElementById('actionModal')) closeModal();
  }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

@endsection