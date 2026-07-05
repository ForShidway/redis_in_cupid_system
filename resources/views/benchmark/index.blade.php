@extends('layouts.app')
@section('title', 'Benchmark — Versi 1 (No Redis)')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-cupid p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="mb-1 fw-700">Query Benchmark</h5>
                    <p class="mb-0" style="color:var(--muted);font-size:0.85rem">
                        Ukur response time query langsung ke MySQL (tanpa cache).
                        Digunakan sebagai baseline sebelum Redis diterapkan.
                    </p>
                </div>
                <form method="POST" action="{{ route('benchmark.run') }}">
                    @csrf
                    <button type="submit" class="btn btn-pink px-4" id="runBtn">
                        <i class="bi bi-play-fill me-1"></i> Jalankan Benchmark
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@if(!empty($benchmarks))
{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card pink">
            <div class="stat-icon" style="background:rgba(232,67,147,0.15)">
                <i class="bi bi-list-check" style="color:#e84393"></i>
            </div>
            <div class="stat-value">{{ count($benchmarks) }}</div>
            <div class="stat-label">Jumlah Query</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card blue">
            <div class="stat-icon" style="background:rgba(108,58,255,0.15)">
                <i class="bi bi-stopwatch" style="color:#9b6bff"></i>
            </div>
            <div class="stat-value" style="color:#9b6bff">
                {{ number_format(collect($benchmarks)->sum('time_ms'), 2) }}<small style="font-size:0.9rem">ms</small>
            </div>
            <div class="stat-label">Total Waktu</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card orange">
            <div class="stat-icon" style="background:rgba(255,140,66,0.15)">
                <i class="bi bi-speedometer" style="color:#ff8c42"></i>
            </div>
            <div class="stat-value" style="color:#ff8c42">
                {{ number_format(collect($benchmarks)->avg('time_ms'), 2) }}<small style="font-size:0.9rem">ms</small>
            </div>
            <div class="stat-label">Rata-rata per Query</div>
        </div>
    </div>
</div>

<div class="card-cupid mb-3">
    <div class="card-header-cupid">
        <i class="bi bi-table" style="color:#e84393"></i> Hasil Benchmark
        <span class="ms-auto version-badge">Direct MySQL — No Redis</span>
    </div>
    <div class="table-responsive">
        <table class="table table-cupid mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Query</th>
                    <th>Query SQL</th>
                    <th>Sumber</th>
                    <th>Waktu (ms)</th>
                    <th>Hasil</th>
                </tr>
            </thead>
            <tbody>
            @foreach($benchmarks as $i => $b)
                <tr>
                    <td style="color:var(--muted)">{{ $i+1 }}</td>
                    <td><strong style="font-size:0.82rem">{{ $b['name'] }}</strong></td>
                    <td><code style="font-size:0.72rem;color:#9b6bff;word-break:break-all">{{ $b['query'] }}</code></td>
                    <td>
                        <span class="badge" style="background:rgba(255,68,102,0.15);color:#ff7799;border:1px solid rgba(255,68,102,0.3)">
                            {{ $b['source'] }}
                        </span>
                    </td>
                    <td>
                        @php $ms = $b['time_ms']; @endphp
                        <span class="fw-700" style="color: {{ $ms < 50 ? '#00d4aa' : ($ms < 200 ? '#ff8c42' : '#ff4466') }}">
                            {{ $ms }} ms
                        </span>
                    </td>
                    <td style="color:var(--muted);font-size:0.82rem">{{ $b['result'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Bar Chart --}}
<div class="card-cupid">
    <div class="card-header-cupid">
        <i class="bi bi-bar-chart" style="color:#6c3aff"></i> Perbandingan Response Time
    </div>
    <div class="p-3" style="height:280px">
        <canvas id="benchChart"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#8888aa';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
const times = {!! json_encode(collect($benchmarks)->pluck('time_ms')) !!};
const labels = {!! json_encode(collect($benchmarks)->pluck('name')) !!};
new Chart(document.getElementById('benchChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Response Time (ms)',
            data: times,
            backgroundColor: times.map(t => t < 50 ? '#00d4aa' : t < 200 ? '#ff8c42' : '#ff4466'),
            borderRadius: 6
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: 'rgba(255,255,255,0.05)' }, title: { display: true, text: 'ms', color: '#8888aa' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush

@else
<div class="card-cupid p-5 text-center">
    <i class="bi bi-speedometer2" style="font-size:3.5rem;color:var(--muted);opacity:0.3;display:block;margin-bottom:1rem"></i>
    <p style="color:var(--muted)">Klik <strong>"Jalankan Benchmark"</strong> untuk mengukur performa query MySQL</p>
    <div class="row g-2 mt-3" style="max-width:500px;margin:0 auto;text-align:left">
        @foreach(['COUNT all pairs','AVG compatibility_score','Filter compatible + ORDER BY','GROUP BY career_field','Multi-filter complex query'] as $q)
        <div class="col-12">
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:0.5rem 0.75rem;font-size:0.82rem;color:var(--muted)">
                <i class="bi bi-play-circle me-2" style="color:#e84393"></i>{{ $q }}
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script>
document.querySelector('#runBtn') && document.querySelector('form[action="{{ route("benchmark.run") }}"]').addEventListener('submit', function() {
    document.getElementById('runBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menjalankan...';
    document.getElementById('runBtn').disabled = true;
});
</script>
@endpush
@endsection
