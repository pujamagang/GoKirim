@extends('layouts.driver')
@section('page_title', 'Statistik Performa')
@section('content')

<style>
  .page-header{margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}

  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}

  .stat-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);padding:20px 16px;position:relative;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;}
  .stat-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg);}
  .stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:var(--radius) var(--radius) 0 0;}
  .sc-green::after{background:linear-gradient(90deg,#22C55E,#4ADE80);}
  .sc-blue::after{background:linear-gradient(90deg,#3B82F6,#60A5FA);}
  .sc-amber::after{background:linear-gradient(90deg,#F59E0B,#FBBF24);}
  .sc-teal::after{background:linear-gradient(90deg,#14B8A6,#2DD4BF);}
  .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:10px;}
  .sc-green .stat-icon{background:#DCFCE7;} .sc-blue  .stat-icon{background:#EFF6FF;}
  .sc-amber .stat-icon{background:#FFFBEB;} .sc-teal  .stat-icon{background:#CCFBF1;}
  .stat-label{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--text-muted);margin-bottom:4px;}
  .stat-value{font-size:24px;font-weight:800;color:var(--text-main);margin-bottom:4px;}
  .stat-sub{font-size:11.5px;color:var(--text-muted);}
  .stat-sub .up{color:var(--green-600);font-weight:700;}

  .two-col{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px;}
  @media(max-width:900px){.two-col{grid-template-columns:1fr;}}

  .chart-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .chart-header{padding:16px 20px;border-bottom:1.5px solid var(--border);font-size:13.5px;font-weight:700;color:var(--text-main);display:flex;align-items:center;gap:7px;background:var(--bg-base);}
  .chart-body{padding:20px;}

  /* BAR CHART */
  .bar-chart-wrap{display:flex;align-items:flex-end;gap:6px;height:180px;}
  .bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;height:100%;}
  .bar-spacer{flex:1;display:flex;align-items:flex-end;width:100%;}
  .bar-fill{
    width:100%;border-radius:6px 6px 0 0;
    background:linear-gradient(180deg,#22C55E,#16A34A);
    min-height:4px;
    transition:height .7s cubic-bezier(.34,1.56,.64,1);
    position:relative;
  }
  .bar-fill.today{background:linear-gradient(180deg,#3B82F6,#2563EB);}
  .bar-fill:hover::after{
    content:attr(data-val);
    position:absolute;top:-26px;left:50%;transform:translateX(-50%);
    background:#1A2E1E;color:#fff;font-size:11px;font-weight:700;
    padding:2px 7px;border-radius:6px;white-space:nowrap;
  }
  .bar-lbl{font-size:10px;font-weight:700;color:var(--text-muted);white-space:nowrap;}
  .bar-val{font-size:11px;font-weight:800;color:var(--green-700);}
  .bar-val.today-val{color:#2563EB;}

  /* Y-axis labels */
  .chart-inner{display:flex;gap:0;align-items:stretch;}
  .y-axis{display:flex;flex-direction:column;justify-content:space-between;padding-bottom:20px;padding-right:8px;min-width:24px;}
  .y-label{font-size:10px;color:var(--text-muted);font-weight:600;text-align:right;}
  .bars-area{flex:1;}

  /* Grid lines */
  .bar-grid{position:relative;height:180px;}
  .grid-line{position:absolute;left:0;right:0;border-top:1px dashed var(--border);}

  /* Progress */
  .progress-row{margin-bottom:16px;}
  .progress-row:last-child{margin-bottom:0;}
  .progress-top{display:flex;justify-content:space-between;margin-bottom:6px;font-size:12.5px;}
  .progress-key{font-weight:600;color:var(--text-main);}
  .progress-val{font-weight:700;}
  .progress-track{height:9px;background:var(--bg-base);border-radius:100px;overflow:hidden;border:1px solid var(--border);}
  .progress-fill{height:100%;border-radius:100px;transition:width .8s cubic-bezier(.34,1.56,.64,1);}

  /* Empty bar state */
  .empty-chart{text-align:center;padding:40px 20px;color:var(--text-muted);}
  .empty-chart .icon{font-size:36px;margin-bottom:10px;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s} .fade-in:nth-child(2){animation-delay:.08s}
  .fade-in:nth-child(3){animation-delay:.12s} .fade-in:nth-child(4){animation-delay:.16s}
</style>

@php
  $completed   = $orders->where('status','selesai');
  $rejected    = $orders->where('status','batal');
  $total       = $orders->count();
  $successRate = $total > 0 ? round($completed->count() / $total * 100) : 0;
  $avgRating   = $ratings->count() > 0 ? round($ratings->avg('rating'), 1) : 0;
  $totalEarning = $completed->sum('price') * 0.8;

  // Data 7 hari terakhir — pakai updated_at karena status 'selesai' di-set saat order selesai
  $days = collect();
  for ($i = 6; $i >= 0; $i--) {
      $date   = now()->subDays($i);
      $ymd    = $date->format('Y-m-d');
      $label  = $date->locale('id')->isoFormat('ddd');   // Sen, Sel, Rab, dst
      $dateLabel = $date->format('d/m');

      $count  = $completed->filter(function ($o) use ($ymd) {
          try {
              $ts = $o->updated_at ?? $o->created_at;
              return $ts && $ts->format('Y-m-d') === $ymd;
          } catch (\Exception $e) {
              return false;
          }
      })->count();

      $days->push([
          'label'    => $label,
          'date'     => $dateLabel,
          'count'    => $count,
          'isToday'  => ($i === 0),
      ]);
  }

  $maxDay = $days->max('count');
@endphp

<div class="page-header fade-in">
  <h1>📊 Statistik Performa</h1>
  <p>Pantau performa dan perkembangan Anda</p>
</div>

{{-- STATS --}}
<div class="stats-grid">
  <div class="stat-card sc-green fade-in">
    <div class="stat-icon">✅</div>
    <div class="stat-label">Order Selesai</div>
    <div class="stat-value">{{ $completed->count() }}</div>
    <div class="stat-sub"><span class="up">↑ Total semua waktu</span></div>
  </div>
  <div class="stat-card sc-amber fade-in">
    <div class="stat-icon">⭐</div>
    <div class="stat-label">Rating Rata-rata</div>
    <div class="stat-value">{{ $avgRating > 0 ? $avgRating : '—' }}</div>
    <div class="stat-sub">dari {{ $ratings->count() }} ulasan</div>
  </div>
  <div class="stat-card sc-teal fade-in">
    <div class="stat-icon">📈</div>
    <div class="stat-label">Tingkat Sukses</div>
    <div class="stat-value">{{ $successRate }}%</div>
    <div class="stat-sub">{{ $rejected->count() }} ditolak</div>
  </div>
  <div class="stat-card sc-blue fade-in">
    <div class="stat-icon">💰</div>
    <div class="stat-label">Total Penghasilan</div>
    <div class="stat-value" style="font-size:18px">Rp {{ number_format($totalEarning) }}</div>
    <div class="stat-sub">Setelah komisi 20%</div>
  </div>
</div>

<div class="two-col">

  {{-- GRAFIK 7 HARI --}}
  <div class="chart-card fade-in">
    <div class="chart-header">📅 Order Selesai 7 Hari Terakhir</div>
    <div class="chart-body">

      @if($maxDay === 0)
        <div class="empty-chart">
          <div class="icon">📭</div>
          <p style="font-size:13px;font-weight:700">Belum ada order selesai minggu ini</p>
          <p style="font-size:12px;margin-top:4px">Data akan muncul setelah menyelesaikan order</p>
        </div>
      @else
        {{-- Nilai Y axis --}}
        @php
          $yMax   = $maxDay;
          $yMid   = ceil($yMax / 2);
          $ySteps = [0, $yMid, $yMax];
        @endphp

        <div style="display:flex;gap:0;align-items:stretch;">

          {{-- Y Axis --}}
          <div style="display:flex;flex-direction:column;justify-content:space-between;padding-bottom:36px;padding-right:8px;min-width:20px;">
            @foreach(array_reverse($ySteps) as $yv)
              <span style="font-size:10px;color:var(--text-muted);font-weight:600;text-align:right;">{{ $yv }}</span>
            @endforeach
          </div>

          {{-- Bars --}}
          <div style="flex:1;position:relative;">
            {{-- Grid lines --}}
            @foreach([0, 50, 100] as $pct)
              <div style="position:absolute;left:0;right:0;top:{{ $pct }}%;border-top:1px dashed var(--border);z-index:0;"></div>
            @endforeach

            <div class="bar-chart-wrap" style="position:relative;z-index:1;">
              @foreach($days as $day)
              @php
                $heightPct = $maxDay > 0 ? round($day['count'] / $maxDay * 100) : 0;
              @endphp
              <div class="bar-col">
                <div class="bar-val {{ $day['isToday'] ? 'today-val' : '' }}">
                  {{ $day['count'] > 0 ? $day['count'] : '' }}
                </div>
                <div class="bar-spacer">
                  <div
                    class="bar-fill {{ $day['isToday'] ? 'today' : '' }}"
                    style="height:{{ $heightPct }}%"
                    data-val="{{ $day['count'] }} order"
                    title="{{ $day['label'] }} {{ $day['date'] }}: {{ $day['count'] }} order">
                  </div>
                </div>
                <div class="bar-lbl">{{ $day['label'] }}</div>
                <div style="font-size:9px;color:var(--text-muted)">{{ $day['date'] }}</div>
              </div>
              @endforeach
            </div>
          </div>

        </div>

        {{-- Legend --}}
        <div style="display:flex;align-items:center;gap:14px;margin-top:14px;font-size:11.5px;color:var(--text-muted);">
          <span style="display:flex;align-items:center;gap:5px;">
            <span style="width:12px;height:12px;border-radius:3px;background:linear-gradient(135deg,#22C55E,#16A34A);display:inline-block;"></span>
            Order selesai
          </span>
          <span style="display:flex;align-items:center;gap:5px;">
            <span style="width:12px;height:12px;border-radius:3px;background:linear-gradient(135deg,#3B82F6,#2563EB);display:inline-block;"></span>
            Hari ini
          </span>
        </div>
      @endif

    </div>
  </div>

  {{-- INDIKATOR PERFORMA --}}
  <div class="chart-card fade-in">
    <div class="chart-header">🎯 Indikator Performa</div>
    <div class="chart-body">

      <div class="progress-row">
        <div class="progress-top">
          <span class="progress-key">Tingkat Penyelesaian</span>
          <span class="progress-val" style="color:var(--green-600)">{{ $successRate }}%</span>
        </div>
        <div class="progress-track">
          <div class="progress-fill" style="width:{{ $successRate }}%;background:linear-gradient(90deg,#22C55E,#4ADE80)"></div>
        </div>
      </div>

      <div class="progress-row">
        @php $kepuasan = $avgRating > 0 ? round($avgRating / 5 * 100) : 0; @endphp
        <div class="progress-top">
          <span class="progress-key">Kepuasan Customer</span>
          <span class="progress-val" style="color:#F59E0B">{{ $kepuasan }}% (⭐ {{ $avgRating }})</span>
        </div>
        <div class="progress-track">
          <div class="progress-fill" style="width:{{ $kepuasan }}%;background:linear-gradient(90deg,#F59E0B,#FBBF24)"></div>
        </div>
      </div>

      <div class="progress-row">
        @php $bintang5Pct = $ratings->count() > 0 ? round($ratings->where('rating',5)->count() / $ratings->count() * 100) : 0; @endphp
        <div class="progress-top">
          <span class="progress-key">Rating Bintang 5 ⭐</span>
          <span class="progress-val" style="color:#F59E0B">{{ $bintang5Pct }}%</span>
        </div>
        <div class="progress-track">
          <div class="progress-fill" style="width:{{ $bintang5Pct }}%;background:linear-gradient(90deg,#F59E0B,#FBBF24)"></div>
        </div>
      </div>

      <div class="progress-row">
        @php $orderBar = min($completed->count() * 5, 100); @endphp
        <div class="progress-top">
          <span class="progress-key">Total Order Selesai</span>
          <span class="progress-val" style="color:#3B82F6">{{ $completed->count() }} order</span>
        </div>
        <div class="progress-track">
          <div class="progress-fill" style="width:{{ $orderBar }}%;background:linear-gradient(90deg,#3B82F6,#60A5FA)"></div>
        </div>
      </div>

      @php
        $todayCount = $days->last()['count'];
        $todayBar   = $maxDay > 0 ? round($todayCount / $maxDay * 100) : 0;
      @endphp
      <div class="progress-row">
        <div class="progress-top">
          <span class="progress-key">Order Hari Ini</span>
          <span class="progress-val" style="color:#2563EB">{{ $todayCount }} order</span>
        </div>
        <div class="progress-track">
          <div class="progress-fill" style="width:{{ max($todayBar, $todayCount > 0 ? 10 : 0) }}%;background:linear-gradient(90deg,#3B82F6,#2563EB)"></div>
        </div>
      </div>

      {{-- Summary box --}}
      <div style="margin-top:18px;background:var(--bg-base);border:1.5px solid var(--border);border-radius:10px;padding:12px 14px;">
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--text-muted);margin-bottom:8px;">Ringkasan</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
          <div style="text-align:center;background:#fff;border-radius:8px;padding:10px;border:1px solid var(--border);">
            <div style="font-size:18px;font-weight:800;color:var(--green-600)">{{ $completed->count() }}</div>
            <div style="font-size:10.5px;color:var(--text-muted);font-weight:600">Selesai</div>
          </div>
          <div style="text-align:center;background:#fff;border-radius:8px;padding:10px;border:1px solid var(--border);">
            <div style="font-size:18px;font-weight:800;color:#EF4444">{{ $rejected->count() }}</div>
            <div style="font-size:10.5px;color:var(--text-muted);font-weight:600">Ditolak</div>
          </div>
          <div style="text-align:center;background:#fff;border-radius:8px;padding:10px;border:1px solid var(--border);">
            <div style="font-size:18px;font-weight:800;color:#F59E0B">{{ $avgRating > 0 ? $avgRating : '—' }}</div>
            <div style="font-size:10.5px;color:var(--text-muted);font-weight:600">Rating</div>
          </div>
          <div style="text-align:center;background:#fff;border-radius:8px;padding:10px;border:1px solid var(--border);">
            <div style="font-size:18px;font-weight:800;color:#2563EB">{{ $todayCount }}</div>
            <div style="font-size:10.5px;color:var(--text-muted);font-weight:600">Hari Ini</div>
          </div>
        </div>
      </div>

    </div>
  </div>

</div>

@endsection