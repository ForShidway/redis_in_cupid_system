@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
.chart-container { position: relative; height: 260px; }
</style>
@endpush

@section('content')
<div class="row g-3 mb-4">
    {{-- Stat Cards --}}
    <div class="col-sm-6 col-xl-auto flex-xl-fill">
        <div class="stat-card pink">
            <div class="stat-icon" style="background:rgba(232,67,147,0.15)">
                <i class="bi bi-people-fill" style="color:#e84393"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
            <div class="stat-label">Total Pasangan</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-auto flex-xl-fill">
        <div class="stat-card green">
            <div class="stat-icon" style="background:rgba(0,212,170,0.15)">
                <i class="bi bi-heart-fill" style="color:#00d4aa"></i>
            </div>
            <div class="stat-value" style="color:#00d4aa">{{ number_format($stats['compatible']) }}</div>
            <div class="stat-label">Compatible ✓</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-auto flex-xl-fill">
        <div class="stat-card red">
            <div class="stat-icon" style="background:rgba(255,68,102,0.15)">
                <i class="bi bi-heartbreak-fill" style="color:#ff4466"></i>
            </div>
            <div class="stat-value" style="color:#ff4466">{{ number_format($stats['not_compatible']) }}</div>
            <div class="stat-label">Not Compatible ✗</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-auto flex-xl-fill">
        <div class="stat-card blue">
            <div class="stat-icon" style="background:rgba(108,58,255,0.15)">
                <i class="bi bi-star-fill" style="color:#9b6bff"></i>
            </div>
            <div class="stat-value" style="color:#9b6bff">{{ $stats['avg_score'] }}</div>
            <div class="stat-label">Rata-rata Score</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-auto flex-xl-fill">
        <div class="stat-card orange">
            <div class="stat-icon" style="background:rgba(255,140,66,0.15)">
                <i class="bi bi-clock-fill" style="color:#ff8c42"></i>
            </div>
            <div class="stat-value" style="color:#ff8c42">{{ $stats['avg_longevity'] }}<small style="font-size:0.9rem">mo</small></div>
            <div class="stat-label">Rata-rata Lama Hubungan</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Compatible Rate Donut --}}
    <div class="col-md-4">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-pie-chart" style="color:#e84393"></i> Kompatibilitas
            </div>
            <div class="p-3">
                <div class="chart-container">
                    <canvas id="compatibleChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Career Distribution --}}
    <div class="col-md-8">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-briefcase" style="color:#6c3aff"></i> Distribusi Career Field (Top 10)
            </div>
            <div class="p-3">
                <div class="chart-container">
                    <canvas id="careerChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Love Language --}}
    <div class="col-md-6">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-chat-heart" style="color:#ff8c42"></i> Distribusi Love Language
            </div>
            <div class="p-3">
                <div class="chart-container">
                    <canvas id="loveLangChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Education Distribution --}}
    <div class="col-md-6">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-mortarboard" style="color:#00d4aa"></i> Distribusi Pendidikan
            </div>
            <div class="p-3">
                <div class="chart-container">
                    <canvas id="educationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#8888aa';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

const COLORS = ['#e84393','#6c3aff','#00d4aa','#ff8c42','#ff4466','#9b6bff','#00b4d8','#f77f00','#22c55e','#ef4444'];

// Compatible Donut
new Chart(document.getElementById('compatibleChart'), {
    type: 'doughnut',
    data: {
        labels: ['Compatible', 'Not Compatible'],
        datasets: [{ data: [{{ $stats['compatible'] }}, {{ $stats['not_compatible'] }}],
            backgroundColor: ['#00d4aa','#ff4466'],
            borderColor: '#1a1a2e', borderWidth: 4 }]
    },
    options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } } }
});

// Career Bar
new Chart(document.getElementById('careerChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($careerDist->pluck('a_career_field')) !!},
        datasets: [{ label: 'Jumlah',
            data: {!! json_encode($careerDist->pluck('total')) !!},
            backgroundColor: COLORS, borderRadius: 6 }]
    },
    options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { grid: { color: 'rgba(255,255,255,0.05)' } }, x: { grid: { display: false } } } }
});

// Love Language
new Chart(document.getElementById('loveLangChart'), {
    type: 'polarArea',
    data: {
        labels: {!! json_encode($loveLangDist->pluck('a_love_language')) !!},
        datasets: [{ data: {!! json_encode($loveLangDist->pluck('total')) !!},
            backgroundColor: COLORS.map(c => c + 'aa') }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

// Education
new Chart(document.getElementById('educationChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($educationDist->pluck('label')) !!},
        datasets: [{ label: 'Jumlah',
            data: {!! json_encode($educationDist->pluck('total')) !!},
            backgroundColor: ['#e84393','#6c3aff','#00d4aa','#ff8c42'],
            borderRadius: 8 }]
    },
    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { grid: { color: 'rgba(255,255,255,0.05)' } }, y: { grid: { display: false } } } }
});
</script>
@endpush
