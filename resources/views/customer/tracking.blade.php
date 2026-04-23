@extends('layouts.customer')
@section('page_title', 'Tracking')
@section('content')
<style>
  .form-wrap{max-width:680px;}
  .page-header{margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  .search-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow-sm);margin-bottom:20px;}
  .search-row{display:flex;gap:10px;}
  .search-input{flex:1;background:var(--bg-base);border:1.5px solid var(--border);border-radius:10px;padding:12px 16px;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;color:var(--text-main);outline:none;transition:border-color .2s;}
  .search-input:focus{border-color:var(--green-500);box-shadow:0 0 0 3px rgba(34,197,94,.12);background:#fff;}
  .search-input::placeholder{color:#A3B9AC;}
  .btn-search{padding:12px 22px;border-radius:10px;border:none;background:linear-gradient(135deg,var(--green-500),var(--green-700));font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;color:#fff;cursor:pointer;white-space:nowrap;box-shadow:0 4px 12px rgba(22,163,74,.28);transition:transform .2s;}
  .btn-search:hover{transform:translateY(-1px);}

  /* Result */
  .result-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;margin-bottom:16px;}
  .result-header{background:linear-gradient(135deg,var(--green-600),var(--green-800));padding:22px 24px;color:#fff;position:relative;overflow:hidden;}
  .result-header::before{content:'🗺️';position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:52px;opacity:.15;}
  .result-resi{font-size:11px;opacity:.7;font-weight:700;text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;}
  .result-resi-val{font-size:20px;font-weight:800;font-family:monospace;letter-spacing:2px;margin-bottom:10px;}
  .result-status{display:inline-block;padding:5px 14px;border-radius:100px;font-size:12px;font-weight:700;}
  .rs-pending {background:rgba(255,255,255,.2);color:#fff;}
  .rs-diproses{background:rgba(255,255,255,.2);color:#fff;}
  .rs-selesai {background:rgba(255,255,255,.2);color:#fff;}

  .result-body{padding:20px 24px;}
  .result-row{display:flex;justify-content:space-between;align-items:flex-start;padding:10px 0;border-bottom:1px solid var(--border);gap:12px;}
  .result-row:last-child{border-bottom:none;}
  .result-key{font-size:12.5px;color:var(--text-muted);font-weight:600;}
  .result-val{font-size:13px;font-weight:700;color:var(--text-main);text-align:right;}

  /* Timeline */
  .timeline-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:22px 24px;box-shadow:var(--shadow-sm);}
  .timeline{position:relative;padding-left:24px;}
  .timeline::before{content:'';position:absolute;left:7px;top:6px;bottom:6px;width:2px;background:var(--border);}
  .tl-item{position:relative;margin-bottom:20px;}
  .tl-item:last-child{margin-bottom:0;}
  .tl-dot{position:absolute;left:-20px;top:3px;width:14px;height:14px;border-radius:50%;background:var(--green-500);border:3px solid #fff;box-shadow:0 0 0 2px #86EFAC;}
  .tl-dot.inactive{background:#E5E7EB;box-shadow:0 0 0 2px #F3F4F6;}
  .tl-time{font-size:11px;color:var(--text-muted);margin-bottom:2px;}
  .tl-label{font-size:13px;font-weight:700;color:var(--text-main);}
  .tl-desc{font-size:12px;color:var(--text-muted);margin-top:2px;}

  /* Not found */
  .not-found{text-align:center;padding:50px 20px;color:var(--text-muted);}
  .not-found .icon{font-size:48px;margin-bottom:14px;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
</style>

<div class="form-wrap">
  <div class="page-header fade-in">
    <h1>🗺️ Tracking Pesanan</h1>
    <p>Masukkan nomor resi untuk melacak pesanan Anda</p>
  </div>

  {{-- SEARCH FORM --}}
  <div class="search-card fade-in">
    <form method="GET" action="{{ route('tracking') }}">
      <div class="search-row">
        <input type="text" name="resi" class="search-input"
          placeholder="Masukkan nomor resi, cth: KRM6512AB..."
          value="{{ request('resi') }}" autofocus>
        <button type="submit" class="btn-search">🔍 Lacak</button>
      </div>
    </form>
  </div>

  {{-- HASIL TRACKING --}}
  @if(request('resi'))
    @if($order)
    @php $st = strtolower($order->status); @endphp

    <div class="result-card fade-in">
      <div class="result-header">
        <div class="result-resi">Nomor Resi</div>
        <div class="result-resi-val">{{ $order->resi }}</div>
        @if($st==='selesai') <span class="result-status rs-selesai">✅ Selesai</span>
        @elseif($st==='diproses') <span class="result-status rs-diproses">🔄 Sedang Diantar</span>
        @else <span class="result-status rs-pending">⏳ Menunggu Driver</span>
        @endif
      </div>
      <div class="result-body">
        <div class="result-row">
          <span class="result-key">Penjemputan</span>
          <span class="result-val">{{ $order->pickup_location }}</span>
        </div>
        <div class="result-row">
          <span class="result-key">Tujuan</span>
          <span class="result-val">{{ $order->destination }}</span>
        </div>
        <div class="result-row">
          <span class="result-key">Driver</span>
          <span class="result-val">{{ $order->driver->name ?? 'Belum ditugaskan' }}</span>
        </div>
        <div class="result-row">
          <span class="result-key">Tanggal Order</span>
          <span class="result-val">{{ $order->created_at->format('d M Y, H:i') }}</span>
        </div>
        <div class="result-row">
          <span class="result-key">Total Harga</span>
          <span class="result-val" style="color:var(--green-700);font-size:15px">Rp {{ number_format($order->price) }}</span>
        </div>
      </div>
    </div>

    <div class="timeline-card fade-in">
      <div style="font-size:13.5px;font-weight:700;margin-bottom:18px;display:flex;align-items:center;gap:7px">📍 Timeline Pengiriman</div>
      <div class="timeline">
        <div class="tl-item">
          <div class="tl-dot"></div>
          <div class="tl-time">{{ $order->created_at->format('d M Y, H:i') }}</div>
          <div class="tl-label">Pesanan Dibuat</div>
          <div class="tl-desc">Menunggu konfirmasi driver</div>
        </div>
        <div class="tl-item">
          <div class="tl-dot {{ !in_array($st,['diproses','selesai']) ? 'inactive' : '' }}"></div>
          <div class="tl-time">—</div>
          <div class="tl-label">Driver Ditugaskan</div>
          <div class="tl-desc">{{ $order->driver ? $order->driver->name.' siap menjemput' : 'Belum ada driver' }}</div>
        </div>
        <div class="tl-item">
          <div class="tl-dot {{ !in_array($st,['diproses','selesai']) ? 'inactive' : '' }}"></div>
          <div class="tl-time">—</div>
          <div class="tl-label">Dalam Perjalanan</div>
          <div class="tl-desc">Driver menuju tujuan</div>
        </div>
        <div class="tl-item">
          <div class="tl-dot {{ $st !== 'selesai' ? 'inactive' : '' }}"></div>
          <div class="tl-time">—</div>
          <div class="tl-label">Terkirim / Selesai</div>
          <div class="tl-desc">Pesanan telah sampai tujuan</div>
        </div>
      </div>
    </div>

    @else
    <div class="result-card fade-in">
      <div class="not-found">
        <div class="icon">🔍</div>
        <p style="font-size:14px;font-weight:700;color:var(--text-main);margin-bottom:6px">Resi tidak ditemukan</p>
        <p style="font-size:13px">Pastikan nomor resi yang Anda masukkan sudah benar.</p>
      </div>
    </div>
    @endif
  @else
  <div style="text-align:center;padding:40px 20px;color:var(--text-muted)">
    <div style="font-size:48px;margin-bottom:14px">🗺️</div>
    <p style="font-size:13px">Masukkan nomor resi untuk mulai melacak pesanan Anda.</p>
  </div>
  @endif

</div>
@endsection