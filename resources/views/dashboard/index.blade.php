@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    /* ── Stat Cards ──────────────────────────────────────────── */
    .stat-card {
        border-radius: 12px;
        padding: 20px 22px;
        color: #fff;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,.10);
        transition: box-shadow .2s, transform .15s;
    }
    .stat-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,.15);
        transform: translateY(-2px);
    }
    .stat-card .stat-icon {
        font-size: 2.6rem;
        opacity: .18;
        position: absolute;
        right: 14px;
        bottom: 10px;
        pointer-events: none;
    }
    .stat-card .stat-value {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }
    .stat-card .stat-label {
        font-size: .76rem;
        opacity: .9;
        margin-top: 5px;
        font-weight: 500;
    }

    /* ── Softer gradient backgrounds ────────────────────────── */
    .stat-card-screening { background: linear-gradient(135deg, #8494D8 0%, #7B62B0 100%); }
    .stat-card-interview  { background: linear-gradient(135deg, #D87CB8 0%, #D06078 100%); }
    .stat-card-final      { background: linear-gradient(135deg, #5AAEE0 0%, #3EC4D8 100%); }
    .stat-card-offer      { background: linear-gradient(135deg, #52BE78 0%, #3DBFAA 100%); }
    .stat-card-hired      { background: linear-gradient(135deg, #C8A468 0%, #D4B878 100%); }
    .stat-card-rejected   { background: linear-gradient(135deg, #E08840 0%, #E0B030 100%); }

    /* ── Chart cards ──────────────────────────────────────────── */
    .chart-card .card-body {
        padding: 14px 18px;
    }
</style>
@endpush

@section('content')

{{-- ── Stat Cards ─────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @php
        $statusCards = [
            ['label' => 'For Screening',      'key' => 'For Screening',      'class' => 'stat-card-screening', 'icon' => 'bi-search'],
            ['label' => 'For Interview',       'key' => 'For Interview',      'class' => 'stat-card-interview',  'icon' => 'bi-chat-dots-fill'],
            ['label' => 'For Final Interview', 'key' => 'For Final Interview','class' => 'stat-card-final',      'icon' => 'bi-person-check-fill'],
            ['label' => 'For Offer',           'key' => 'For Offer',          'class' => 'stat-card-offer',      'icon' => 'bi-envelope-check-fill'],
            ['label' => 'Hired',               'key' => 'Hired',              'class' => 'stat-card-hired',      'icon' => 'bi-briefcase-fill'],
            ['label' => 'Rejected',            'key' => 'Rejected',           'class' => 'stat-card-rejected',   'icon' => 'bi-x-circle-fill'],
        ];
    @endphp

    @foreach($statusCards as $card)
        <div class="col-6 col-sm-4 col-xl-2">
            <div class="stat-card {{ $card['class'] }}">
                <div class="stat-value">{{ $counts[$card['key']] ?? 0 }}</div>
                <div class="stat-label">{{ $card['label'] }}</div>
                <i class="bi {{ $card['icon'] }} stat-icon"></i>
            </div>
        </div>
    @endforeach
</div>

{{-- ── Charts ──────────────────────────────────────────────────── --}}
<div class="row g-3">

    {{-- Monthly Hires --}}
    <div class="col-12 col-xl-7">
        <div class="card chart-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-bar-chart-line me-2" style="color:var(--sage-dark);"></i>
                    <strong>Monthly Hires</strong>
                    <span class="text-muted fw-normal ms-1" style="font-size:.82rem;">{{ $year }}</span>
                </span>
                <span class="badge bg-secondary" style="font-weight:500;">Current Year</span>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" style="max-height: 200px;"></canvas>
            </div>
        </div>
    </div>

    {{-- Application Status Overview --}}
    <div class="col-12 col-xl-5">
        <div class="card chart-card">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2" style="color:var(--sage-dark);"></i>
                <strong>Application Status Overview</strong>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" style="max-height: 200px;"></canvas>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const monthLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const monthData   = @json(array_values($monthly));

    // ── Monthly Hires Bar Chart ────────────────────────────────
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Hires',
                data: monthData,
                backgroundColor: 'rgba(156,171,132,.65)',
                borderColor: '#9CAB84',
                borderWidth: 1.5,
                borderRadius: 5,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + (ctx.parsed.y === 1 ? ' hire' : ' hires'),
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { size: 11 } },
                    grid: { color: '#f0f2ed' },
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid: { display: false },
                }
            }
        }
    });

    // ── Application Status Doughnut ───────────────────────────
    const statusLabels = @json(array_keys($counts));
    const statusData   = @json(array_values($counts));
    const palette      = ['#6366f1','#ec4899','#3b82f6','#22c55e','#BE9A60','#f97316'];

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: palette,
                borderColor: '#fff',
                borderWidth: 3,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 11,
                        padding: 12,
                        font: { size: 11 },
                        color: '#555',
                    }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.label + ': ' + ctx.parsed,
                    }
                }
            }
        }
    });
</script>
@endpush
