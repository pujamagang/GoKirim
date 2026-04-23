@extends('layouts.driver')
@section('page_title', 'Rating & Ulasan')
@section('content')
<style>
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}
  .two-col{display:grid;grid-template-columns:260px 1fr;gap:20px;}
  @media(max-width:900px){.two-col{grid-template-columns:1fr;}}
 
  /* SCORE CARD */
  .score-card{background:linear-gradient(135deg,var(--green-600),var(--green-800));border-radius:var(--radius);padding:28px 20px;text-align:center;color:#fff;box-shadow:0 8px 32px rgba(22,163,74,.28);margin-bottom:16px;}
  .score-val{font-size:56px;font-weight:800;line-height:1;}
  .score-stars{font-size:22px;margin:10px 0;}
  .score-count{font-size:13px;opacity:.75;}
 
  /* STAR BARS */
  .bar-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:20px;box-shadow:var(--shadow-sm);}
  .bar-row{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
  .bar-row:last-child{margin-bottom:0;}
  .bar-label{font-size:12px;font-weight:700;color:var(--text-muted);width:20px;flex-shrink:0;text-align:right;}
  .bar-track{flex:1;height:8px;background:var(--bg-base);border-radius:100px;overflow:hidden;}
  .bar-fill{height:100%;background:linear-gradient(90deg,#F59E0B,#FBBF24);border-radius:100px;transition:width .6s ease;}
  .bar-count{font-size:12px;font-weight:700;color:var(--text-muted);width:20px;}
 
  /* REVIEW LIST */
  .table-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .table-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1.5px solid var(--border);background:var(--bg-base);}
  .table-title{font-size:13.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:8px;}
  .pill{font-size:11px;font-weight:700;background:var(--green-100);color:var(--green-700);padding:3px 10px;border-radius:100px;}
  .review-item{padding:16px 20px;border-bottom:1px solid var(--border);}
  .review-item:last-child{border-bottom:none;}
  .review-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;}
  .review-customer{display:flex;align-items:center;gap:8px;}
  .cust-avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--green-500),var(--green-700));display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#fff;}
  .cust-name{font-size:13px;font-weight:700;color:var(--text-main);}
  .cust-date{font-size:11px;color:var(--text-muted);}
  .review-stars{font-size:14px;}
  .review-text{font-size:13px;color:var(--text-muted);line-height:1.6;}
  .empty-state{text-align:center;padding:50px 20px;color:var(--text-muted);}
 
  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
</style>
 
@php
  $avgRating = $ratings->count() > 0 ? round($ratings->avg('rating'), 1) : 0;
  $total     = $ratings->count();
  $dist      = [];
  for ($i = 5; $i >= 1; $i--) {
    $dist[$i] = $ratings->where('rating', $i)->count();
  }
@endphp
 
<div class="page-header fade-in"><div><h1>⭐ Rating & Ulasan</h1><p>Pantau penilaian customer terhadap layanan Anda</p></div></div>
 
<div class="two-col">
  <div>
    <div class="score-card fade-in">
      <div class="score-val">{{ $avgRating }}</div>
      <div class="score-stars">
        @for($i=1;$i<=5;$i++){{ $i <= round($avgRating) ? '⭐' : '☆' }}@endfor
      </div>
      <div class="score-count">{{ $total }} ulasan</div>
    </div>
    <div class="bar-card fade-in">
      @foreach($dist as $star => $count)
      <div class="bar-row">
        <span class="bar-label">{{ $star }}</span>
        <div class="bar-track">
          <div class="bar-fill" style="width:{{ $total > 0 ? ($count/$total*100) : 0 }}%"></div>
        </div>
        <span class="bar-count">{{ $count }}</span>
      </div>
      @endforeach
    </div>
  </div>
 
  <div class="table-card fade-in">
    <div class="table-card-header">
      <div class="table-title">💬 Ulasan Customer <span class="pill">{{ $total }} ulasan</span></div>
    </div>
    @forelse($ratings as $r)
    <div class="review-item">
      <div class="review-top">
        <div class="review-customer">
          <div class="cust-avatar">{{ strtoupper(substr($r->user->name??'C',0,1)) }}</div>
          <div>
            <div class="cust-name">{{ $r->user->name ?? 'Customer' }}</div>
            <div class="cust-date">{{ \Carbon\Carbon::parse($r->created_at)->format('d M Y') }}</div>
          </div>
        </div>
        <div class="review-stars">
          @for($i=1;$i<=5;$i++){{ $i<=$r->rating ? '⭐' : '☆' }}@endfor
        </div>
      </div>
      <div class="review-text">{{ $r->review ?? 'Tidak ada komentar.' }}</div>
    </div>
    @empty
    <div class="empty-state"><div style="font-size:40px;margin-bottom:12px">⭐</div><p>Belum ada ulasan.</p></div>
    @endforelse
  </div>
</div>
@endsection
 