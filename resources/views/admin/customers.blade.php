@extends('layouts.admin')

@section('page_title', 'Manajemen Customer')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-100:#DCFCE7;--green-500:#22C55E;--green-600:#16A34A;--green-700:#15803D;--green-800:#166534;
    --border:#D1F0E0;--bg-base:#F2FBF6;--text-main:#1A2E1E;--text-muted:#6B8F78;
    --shadow-sm:0 1px 4px rgba(22,163,74,0.08);--shadow-lg:0 8px 32px rgba(22,163,74,0.14);--radius:16px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  .cust-wrap{font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main);}

  /* ── HEADER ── */
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:14px;}
  .page-header-left h1{font-size:24px;font-weight:800;letter-spacing:-0.4px;}
  .page-header-left p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  /* ── STATS ── */
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  @media(max-width:500px){.stats-grid{grid-template-columns:1fr;}}

  .stat-card{
    background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);
    padding:20px 18px;position:relative;overflow:hidden;
    box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;
  }
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{
    content:'';position:absolute;top:0;left:0;right:0;height:4px;
    border-radius:var(--radius) var(--radius) 0 0;
  }
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-blue::after {background:linear-gradient(90deg,#3B82F6,#60A5FA);}
  .sc-teal::after {background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}

  .stat-icon{
    width:40px;height:40px;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    font-size:18px;margin-bottom:12px;
  }
  .sc-green .stat-icon{background:#DCFCE7;}
  .sc-blue  .stat-icon{background:#EFF6FF;}
  .sc-teal  .stat-icon{background:#CCFBF1;}
  .sc-amber .stat-icon{background:#FFFBEB;}

  .stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:5px;}
  .stat-value{font-size:30px;font-weight:800;color:var(--text-main);margin-bottom:6px;line-height:1;}
  .stat-sub{font-size:12px;color:var(--text-muted);}
  .stat-sub .up  {color:var(--green-600);font-weight:700;}
  .stat-sub .down{color:#EF4444;font-weight:700;}

  /* ── TOOLBAR ── */
  .toolbar{display:flex;align-items:center;gap:12px;margin-bottom:18px;flex-wrap:wrap;}
  .search-box{flex:1;min-width:220px;position:relative;}
  .search-box input{
    width:100%;background:#fff;border:1.5px solid var(--border);
    border-radius:10px;padding:10px 16px 10px 40px;
    font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;
    color:var(--text-main);outline:none;box-shadow:var(--shadow-sm);
    transition:border-color .2s,box-shadow .2s;
  }
  .search-box input::placeholder{color:#A3B9AC;}
  .search-box input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,0.12);}
  .search-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:15px;pointer-events:none;}

  .filter-select{
    background:#fff;border:1.5px solid var(--border);border-radius:10px;
    padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;
    font-size:13px;font-weight:600;color:var(--text-main);
    outline:none;cursor:pointer;box-shadow:var(--shadow-sm);
    transition:border-color .2s;
  }
  .filter-select:focus{border-color:var(--green-500);}

  /* ── TABLE CARD ── */
  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{
    display:flex;align-items:center;justify-content:space-between;
    padding:18px 22px;border-bottom:1.5px solid var(--border);
  }
  .table-title{font-size:14.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .table-count-pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}

  .table-wrap{overflow-x:auto;}
  table{width:100%;border-collapse:collapse;}
  thead tr th{
    padding:11px 16px;font-size:11px;font-weight:700;letter-spacing:0.8px;
    text-transform:uppercase;color:var(--text-muted);text-align:left;
    background:var(--bg-base);border-bottom:1.5px solid var(--border);white-space:nowrap;
  }
  tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  tbody tr:last-child{border-bottom:none;}
  tbody tr:hover{background:#F5FDF8;}
  tbody tr td{padding:13px 16px;font-size:13.5px;color:var(--text-main);vertical-align:middle;}

  /* ── TD STYLES ── */
  .td-customer{display:flex;align-items:center;gap:10px;}
  .cust-avatar{
    width:36px;height:36px;border-radius:50%;flex-shrink:0;
    background:linear-gradient(135deg,var(--green-500),var(--green-800));
    display:inline-flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:800;color:#fff;
  }
  .cust-name {font-weight:600;font-size:13.5px;}
  .cust-since{font-size:11px;color:var(--text-muted);margin-top:1px;}

  .status-badge{display:inline-block;padding:4px 12px;border-radius:100px;font-size:11.5px;font-weight:700;}
  .s-aktif   {background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}
  .s-nonaktif{background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;}

  /* order count badge */
  .order-count-badge{
    display:inline-flex;align-items:center;gap:5px;
    background:var(--bg-base);border:1.5px solid var(--border);
    color:var(--text-muted);font-size:12px;font-weight:700;
    padding:4px 10px;border-radius:100px;
  }

  /* ── EMPTY STATE ── */
  .empty-state{text-align:center;padding:60px 20px;color:var(--text-muted);}
  .empty-state .empty-icon{font-size:48px;margin-bottom:14px;}

  /* ── PAGINATION ── */
  .pagination-wrap{
    display:flex;align-items:center;justify-content:space-between;
    padding:14px 22px;border-top:1.5px solid var(--border);
    font-size:12.5px;color:var(--text-muted);flex-wrap:wrap;gap:10px;
  }

  /* ── ANIMATIONS ── */
  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s}
  .fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s}
  .fade-in:nth-child(4){animation-delay:.16s}
</style>

<div class="cust-wrap">

  <!-- HEADER -->
  <div class="page-header">
    <div class="page-header-left">
      <h1>👥 Manajemen Customer</h1>
      <p>Kelola semua pengguna terdaftar GoKirim</p>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">👥</div>
      <div class="stat-label">Total Customer</div>
      <div class="stat-value">{{ $customers->count() }}</div>
      <div class="stat-sub"><span class="up">↑ 12%</span> vs bulan lalu</div>
    </div>

    <div class="stat-card sc-blue fade-in">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Customer Aktif</div>
      <div class="stat-value">{{ $customers->where('status', 1)->count() ?: $customers->count() }}</div>
      <div class="stat-sub"><span class="up">Terverifikasi</span></div>
    </div>

    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">🆕</div>
      <div class="stat-label">Bulan Ini</div>
      <div class="stat-value">
        {{ $customers->filter(fn($c) => \Carbon\Carbon::parse($c->created_at)->isCurrentMonth())->count() }}
      </div>
      <div class="stat-sub">Customer baru</div>
    </div>

    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">📦</div>
      <div class="stat-label">Pernah Order</div>
      <div class="stat-value">
        {{ $customers->filter(fn($c) => isset($c->orders) && $c->orders->count() > 0)->count() }}
      </div>
      <div class="stat-sub">Dari total customer</div>
    </div>
  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari nama atau email customer...">
    </div>
    <select class="filter-select" id="sortFilter">
      <option value="newest">🕐 Terbaru</option>
      <option value="oldest">🕐 Terlama</option>
      <option value="name">🔤 Nama A–Z</option>
    </select>
  </div>

  <!-- TABLE -->
  <div class="table-card">
    <div class="table-card-header">
      <div class="table-title">
        🧑 Daftar Customer
        <span class="table-count-pill" id="rowCount">{{ $customers->count() }} customer</span>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Customer</th>
            <th>Email</th>
            <th>Bergabung</th>
            <th>Total Order</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="customerBody">
          @forelse($customers as $customer)
          <tr class="customer-row"
              data-name="{{ strtolower($customer->name) }}"
              data-email="{{ strtolower($customer->email) }}"
              data-date="{{ $customer->created_at }}">

            <td>
              <div class="td-customer">
                <div class="cust-avatar">{{ strtoupper(substr($customer->name, 0, 1)) }}</div>
                <div>
                  <div class="cust-name customer-name">{{ $customer->name }}</div>
                  <div class="cust-since">ID #{{ $customer->id }}</div>
                </div>
              </div>
            </td>

            <td>
              <span class="customer-email" style="font-size:13px;color:var(--text-muted);">
                {{ $customer->email }}
              </span>
            </td>

            <td>
              <span style="font-size:13px;color:var(--text-muted);">
                {{ \Carbon\Carbon::parse($customer->created_at)->format('d M Y') }}
              </span>
            </td>

            <td>
              <span class="order-count-badge">
                📦 {{ isset($customer->orders) ? $customer->orders->count() : 0 }} order
              </span>
            </td>

            <td>
              @if(isset($customer->status) && $customer->status == 0)
                <span class="status-badge s-nonaktif">⛔ Nonaktif</span>
              @else
                <span class="status-badge s-aktif">✅ Aktif</span>
              @endif
            </td>

          </tr>
          @empty
          <tr>
            <td colspan="5">
              <div class="empty-state">
                <div class="empty-icon">👥</div>
                <p style="font-size:14px;">Belum ada customer terdaftar.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $customers->count() }}</b> dari {{ $customers->count() }} customer</span>
    </div>
  </div>

</div>

@section('scripts')
<script>
  const searchInput = document.getElementById('searchInput');
  const sortFilter  = document.getElementById('sortFilter');
  const tbody       = document.getElementById('customerBody');
  const rowCount    = document.getElementById('rowCount');
  const visCount    = document.getElementById('visibleCount');

  function filterAndSort() {
    const q    = searchInput.value.toLowerCase();
    const sort = sortFilter.value;
    let rows   = Array.from(document.querySelectorAll('.customer-row'));
    let count  = 0;

    // Filter
    rows.forEach(row => {
      const match = row.dataset.name.includes(q) || row.dataset.email.includes(q);
      row.style.display = match ? '' : 'none';
      if (match) count++;
    });

    // Sort visible rows
    const visible = rows.filter(r => r.style.display !== 'none');
    visible.sort((a, b) => {
      if (sort === 'name')    return a.dataset.name.localeCompare(b.dataset.name);
      if (sort === 'oldest')  return new Date(a.dataset.date) - new Date(b.dataset.date);
      return new Date(b.dataset.date) - new Date(a.dataset.date); // newest
    });
    visible.forEach(row => tbody.appendChild(row));

    visCount.textContent = count;
    rowCount.textContent = count + ' customer';
  }

  searchInput.addEventListener('input', filterAndSort);
  sortFilter.addEventListener('change', filterAndSort);
</script>
@endsection

@endsection