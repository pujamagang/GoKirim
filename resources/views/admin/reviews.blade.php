@extends('layouts.admin')

@section('page_title', 'Ulasan & Rating Driver')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --green-100:#DCFCE7;--green-500:#22C55E;--green-600:#16A34A;--green-700:#15803D;--green-800:#166534;
    --border:#D1F0E0;--bg-base:#F2FBF6;--text-main:#1A2E1E;--text-muted:#6B8F78;
    --shadow-sm:0 1px 4px rgba(22,163,74,0.08);--shadow-lg:0 8px 32px rgba(22,163,74,0.14);--radius:16px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  .rating-wrap{font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main);}

  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;}
  .page-header-left h1{font-size:24px;font-weight:800;letter-spacing:-0.4px;}
  .page-header-left p{font-size:13px;color:var(--text-muted);margin-top:3px;}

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
  .sc-green .stat-icon{background:#DCFCE7;} .sc-teal .stat-icon{background:#CCFBF1;} .sc-amber .stat-icon{background:#FFFBEB;} .sc-red .stat-icon{background:#FEF2F2;}
  .stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:5px;}
  .stat-value{font-size:28px;font-weight:800;color:var(--text-main);margin-bottom:6px;}
  .stat-sub{font-size:12px;color:var(--text-muted);}
  .stat-sub .up{color:var(--green-600);font-weight:700;} .stat-sub .down{color:#EF4444;font-weight:700;}

  /* STARS DISPLAY */
  .big-rating{display:flex;align-items:center;gap:6px;font-size:28px;font-weight:800;color:var(--text-main);}
  .stars-row{display:flex;gap:2px;}
  .star{font-size:16px;}

  /* TOOLBAR */
  .toolbar{display:flex;align-items:center;gap:12px;margin-bottom:18px;flex-wrap:wrap;}
  .search-box{flex:1;min-width:200px;position:relative;}
  .search-box input{width:100%;background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 16px 10px 40px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;color:var(--text-main);outline:none;box-shadow:var(--shadow-sm);transition:border-color .2s,box-shadow .2s;}
  .search-box input::placeholder{color:#A3B9AC;}
  .search-box input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);}
  .search-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:15px;pointer-events:none;}
  .filter-select{background:#fff;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;color:var(--text-main);outline:none;cursor:pointer;box-shadow:var(--shadow-sm);}

  /* TABLE */
  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1.5px solid var(--border);}
  .table-title{font-size:14.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .table-count-pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}
  .table-wrap{overflow-x:auto;}
  table{width:100%;border-collapse:collapse;}
  thead tr th{padding:11px 16px;font-size:11px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:var(--text-muted);text-align:left;background:var(--bg-base);border-bottom:1.5px solid var(--border);white-space:nowrap;}
  tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  tbody tr:last-child{border-bottom:none;}
  tbody tr:hover{background:#F5FDF8;}
  tbody tr td{padding:13px 16px;font-size:13.5px;color:var(--text-main);vertical-align:middle;}

  .td-driver{display:flex;align-items:center;gap:10px;}
  .driver-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--green-500),var(--green-800));display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#fff;flex-shrink:0;}
  .driver-name{font-weight:600;font-size:13.5px;}

  .td-customer{display:flex;align-items:center;gap:8px;}
  .cust-avatar{width:28px;height:28px;border-radius:50%;background:#E2E8F0;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#64748B;flex-shrink:0;}
  .cust-name{font-size:13px;color:var(--text-muted);}

  .review-text{font-size:12.5px;color:var(--text-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}

  .rating-val{font-weight:800;color:var(--text-main);font-size:15px;}

  .flag-badge{display:inline-block;padding:4px 12px;border-radius:100px;font-size:11.5px;font-weight:700;}
  .f-ok{background:#F0FDF4;color:var(--green-700);border:1px solid var(--green-100);}
  .f-flagged{background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;}

  .action-btn{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:8px;font-size:14px;cursor:pointer;border:none;background:transparent;transition:background .15s;}
  .action-btn:hover{background:var(--green-100);}
  .btn-delete-review{background:transparent;border:none;cursor:pointer;padding:4px 10px;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;color:#DC2626;transition:background .15s;}
  .btn-delete-review:hover{background:#FEF2F2;}

  .pagination-wrap{display:flex;align-items:center;justify-content:space-between;padding:14px 22px;border-top:1.5px solid var(--border);font-size:12.5px;color:var(--text-muted);flex-wrap:wrap;gap:10px;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s} .fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s} .fade-in:nth-child(4){animation-delay:.16s}
</style>


<div class="rating-wrap">

  <div class="page-header">
    <div class="page-header-left">
      <h1>⭐ Ulasan & Rating Driver</h1>
      <p>Monitor kualitas layanan driver berdasarkan ulasan customer</p>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card sc-amber fade-in">
      <div class="stat-icon">⭐</div>
      <div class="stat-label">Rata-rata Rating</div>
      <div class="big-rating">
        {{ number_format($reviews->avg('rating'), 1) }}
        <div class="stars-row">
          @for($i=1;$i<=5;$i++)
            <span class="star">{{ $i <= round($reviews->avg('rating')) ? '⭐' : '☆' }}</span>
          @endfor
        </div>
      </div>
      <div class="stat-sub" style="margin-top:6px">dari {{ $reviews->count() }} ulasan</div>
    </div>
    <div class="stat-card sc-green fade-in">
      <div class="stat-icon">😊</div>
      <div class="stat-label">Rating Positif (4-5 ⭐)</div>
      <div class="stat-value">{{ $reviews->whereIn('rating',[4,5])->count() }}</div>
      <div class="stat-sub"><span class="up">{{ $reviews->count()>0 ? round($reviews->whereIn('rating',[4,5])->count()/$reviews->count()*100) : 0 }}%</span> dari total</div>
    </div>
    <div class="stat-card sc-teal fade-in">
      <div class="stat-icon">😐</div>
      <div class="stat-label">Rating Netral (3 ⭐)</div>
      <div class="stat-value">{{ $reviews->where('rating',3)->count() }}</div>
      <div class="stat-sub">Perlu perhatian</div>
    </div>
    <div class="stat-card sc-red fade-in">
      <div class="stat-icon">😞</div>
      <div class="stat-label">Rating Buruk (1-2 ⭐)</div>
      <div class="stat-value">{{ $reviews->whereIn('rating',[1,2])->count() }}</div>
      <div class="stat-sub"><span class="down">Perlu evaluasi</span></div>
    </div>
  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <div class="search-box">
      <span class="search-icon">🔎</span>
      <input type="text" id="searchInput" placeholder="Cari driver atau customer..."/>
    </div>
    <select class="filter-select" id="ratingFilter">
      <option value="">Semua Rating</option>
      <option value="5">⭐⭐⭐⭐⭐ 5 Bintang</option>
      <option value="4">⭐⭐⭐⭐ 4 Bintang</option>
      <option value="3">⭐⭐⭐ 3 Bintang</option>
      <option value="2">⭐⭐ 2 Bintang</option>
      <option value="1">⭐ 1 Bintang</option>
    </select>
    <select class="filter-select" id="flagFilter">
      <option value="">Semua Ulasan</option>
      <option value="flagged">🚩 Dilaporkan</option>
      <option value="ok">✅ Normal</option>
    </select>
  </div>

  <!-- TABLE -->
  <div class="table-card">
    <div class="table-card-header">
      <div class="table-title">
        💬 Daftar Ulasan
        <span class="table-count-pill" id="rowCount">{{ $reviews->count() }} ulasan</span>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Driver</th>
            <th>Customer</th>
            <th>Rating</th>
            <th>Ulasan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reviews as $review)
          @php $flagged = $review->is_flagged ?? false; @endphp
          <tr class="review-row"
              data-rating="{{ $review->rating }}"
              data-flag="{{ $flagged ? 'flagged' : 'ok' }}"
              data-search="{{ strtolower(($review->driver->name ?? '').' '.($review->user->name ?? '')) }}">
            <td>
              <div class="td-driver">
                <div class="driver-avatar">{{ strtoupper(substr($review->driver->name ?? 'D', 0, 1)) }}</div>
                <div class="driver-name">{{ $review->driver->name ?? '-' }}</div>
              </div>
            </td>
            <td>
              <div class="td-customer">
                <div class="cust-avatar">{{ strtoupper(substr($review->user->name ?? 'C', 0, 1)) }}</div>
                <div class="cust-name">{{ $review->user->name ?? '-' }}</div>
              </div>
            </td>
            <td>
              <div style="display:flex;align-items:center;gap:5px">
                <span class="rating-val">{{ $review->rating }}</span>
                <span style="font-size:14px">
                  @for($i=1;$i<=5;$i++){{ $i<=$review->rating ? '⭐' : '☆' }}@endfor
                </span>
              </div>
            </td>
            <td><span class="review-text" title="{{ $review->review }}">{{ $review->review ?? '-' }}</span></td>
            <td style="font-size:12.5px;color:var(--text-muted);white-space:nowrap">{{ $review->created_at->format('d M Y') }}</td>
            <td>
              @if($flagged)
                <span class="flag-badge f-flagged">🚩 Dilaporkan</span>
              @else
                <span class="flag-badge f-ok">✅ Normal</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:4px;align-items:center">
                <button class="action-btn" title="Detail">👁️</button>
                <button class="btn-delete-review" onclick="deleteReview({{ $review->id }}, this)">🗑️</button>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="7">
            <div style="text-align:center;padding:60px 20px;color:var(--text-muted)">
              <div style="font-size:48px;margin-bottom:14px">⭐</div>
              <p style="font-size:14px">Belum ada ulasan tersedia.</p>
            </div>
          </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      <span>Menampilkan <b id="visibleCount">{{ $reviews->count() }}</b> dari {{ $reviews->count() }} ulasan</span>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
  const rows = document.querySelectorAll('.review-row');
  function filterTable() {
    const q      = document.getElementById('searchInput').value.toLowerCase();
    const rating = document.getElementById('ratingFilter').value;
    const flag   = document.getElementById('flagFilter').value;
    let count = 0;
    rows.forEach(row => {
      const show = row.dataset.search.includes(q)
        && (!rating || row.dataset.rating === rating)
        && (!flag   || row.dataset.flag   === flag);
      row.style.display = show ? '' : 'none';
      if(show) count++;
    });
    document.getElementById('visibleCount').textContent = count;
    document.getElementById('rowCount').textContent = count + ' ulasan';
  }
  document.getElementById('searchInput').addEventListener('input', filterTable);
  document.getElementById('ratingFilter').addEventListener('change', filterTable);
  document.getElementById('flagFilter').addEventListener('change', filterTable);

  function deleteReview(id, btn) {
    if(!confirm('Hapus ulasan ini?')) return;
    axios.delete(`/admin/reviews/${id}`)
      .then(() => { btn.closest('tr').remove(); alert('Ulasan dihapus.'); })
      .catch(() => alert('Gagal menghapus ulasan.'));
  }
</script>

@endsection