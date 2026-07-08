@extends('layouts.app')
@section('title', 'Benchmark — MySQL vs Redis')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-cupid p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h5 class="mb-1 fw-700">⚡ Benchmark MySQL vs Redis</h5>
                    <p class="mb-0" style="color:var(--muted);font-size:0.85rem">
                        Bandingkan response time <strong>MySQL</strong> (tanpa cache) vs <strong>Redis HIT</strong> (dari cache).
                        Setiap benchmark dijalankan 3 skenario: MySQL Direct → Redis MISS → Redis HIT.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <form method="POST" action="{{ route('cache.flush') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary px-3" style="font-size:0.83rem">
                            <i class="bi bi-trash3 me-1"></i> Flush Cache
                        </button>
                    </form>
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
</div>

@if(session('success'))
<div class="alert alert-success mb-3" style="background:rgba(0,212,170,0.1);border:1px solid rgba(0,212,170,0.3);color:#00d4aa;border-radius:10px">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

@if(!empty($benchmarks))

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card pink">
            <div class="stat-icon" style="background:rgba(232,67,147,0.15)">
                <i class="bi bi-list-check" style="color:#e84393"></i>
            </div>
            <div class="stat-value">{{ count($benchmarks) }}</div>
            <div class="stat-label">Jumlah Query</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:var(--card)">
            <div class="stat-icon" style="background:rgba(255,68,68,0.15)">
                <i class="bi bi-database" style="color:#ff4444"></i>
            </div>
            <div class="stat-value" style="color:#ff4444">
                {{ number_format(collect($benchmarks)->sum('mysql_time'), 1) }}<small style="font-size:0.9rem">ms</small>
            </div>
            <div class="stat-label">Total MySQL</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:var(--card)">
            <div class="stat-icon" style="background:rgba(0,212,170,0.15)">
                <i class="bi bi-lightning-fill" style="color:#00d4aa"></i>
            </div>
            <div class="stat-value" style="color:#00d4aa">
                {{ number_format(collect($benchmarks)->sum('redis_hit'), 2) }}<small style="font-size:0.9rem">ms</small>
            </div>
            <div class="stat-label">Total Redis HIT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="stat-icon" style="background:rgba(108,58,255,0.15)">
                <i class="bi bi-speedometer2" style="color:#9b6bff"></i>
            </div>
            @php $avgSpeedup = collect($benchmarks)->avg('speedup'); @endphp
            <div class="stat-value" style="color:#9b6bff">{{ number_format($avgSpeedup, 1) }}x</div>
            <div class="stat-label">Rata-rata Speedup</div>
        </div>
    </div>
</div>

{{-- Tabel Perbandingan --}}
<div class="card-cupid mb-4">
    <div class="card-header-cupid">
        <i class="bi bi-table" style="color:#e84393"></i> Hasil Perbandingan Detail
        <span class="ms-auto version-badge" style="background:rgba(0,212,170,0.15);color:#00d4aa;border-color:rgba(0,212,170,0.3)">
            ✅ Redis Aktif
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-cupid mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Query</th>
                    <th>SQL</th>
                    <th style="color:#ff4444">MySQL (ms)</th>
                    <th style="color:#ff8c42">Redis MISS (ms)</th>
                    <th style="color:#00d4aa">Redis HIT (ms)</th>
                    <th style="color:#9b6bff">Speedup</th>
                    <th>Hasil</th>
                </tr>
            </thead>
            <tbody>
            @foreach($benchmarks as $i => $b)
                <tr>
                    <td style="color:var(--muted)">{{ $i+1 }}</td>
                    <td><strong style="font-size:0.82rem">{{ $b['name'] }}</strong></td>
                    <td><code style="font-size:0.7rem;color:#9b6bff;word-break:break-all">{{ $b['query'] }}</code></td>
                    {{-- MySQL Time --}}
                    <td>
                        <span class="fw-700" style="color:#ff4466">{{ $b['mysql_time'] }} ms</span>
                    </td>
                    {{-- Redis MISS --}}
                    <td>
                        <span style="color:#ff8c42">{{ $b['redis_miss'] }} ms</span>
                        <br><small style="color:var(--muted);font-size:0.7rem">MISS</small>
                    </td>
                    {{-- Redis HIT --}}
                    <td>
                        <span class="fw-700" style="color:#00d4aa">{{ $b['redis_hit'] }} ms</span>
                        <br><small style="color:#00d4aa;font-size:0.7rem">HIT ✓</small>
                    </td>
                    {{-- Speedup --}}
                    <td>
                        @php $speedup = $b['speedup']; @endphp
                        <span class="badge fw-700" style="
                            font-size:0.85rem;padding:4px 10px;
                            background: {{ $speedup >= 50 ? 'rgba(0,212,170,0.2)' : ($speedup >= 10 ? 'rgba(155,107,255,0.2)' : 'rgba(255,140,66,0.2)') }};
                            color: {{ $speedup >= 50 ? '#00d4aa' : ($speedup >= 10 ? '#9b6bff' : '#ff8c42') }};
                            border: 1px solid {{ $speedup >= 50 ? 'rgba(0,212,170,0.4)' : ($speedup >= 10 ? 'rgba(155,107,255,0.4)' : 'rgba(255,140,66,0.4)') }};
                        ">
                            {{ $speedup }}x
                        </span>
                    </td>
                    <td style="color:var(--muted);font-size:0.82rem">{{ $b['result'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Chart: MySQL vs Redis --}}
<div class="card-cupid">
    <div class="card-header-cupid">
        <i class="bi bi-bar-chart" style="color:#6c3aff"></i> Visualisasi Perbandingan Response Time
    </div>
    <div class="p-3" style="height:320px">
        <canvas id="benchChart"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#8888aa';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

const labels  = {!! json_encode(collect($benchmarks)->pluck('name')) !!};
const mysql   = {!! json_encode(collect($benchmarks)->pluck('mysql_time')) !!};
const rMiss   = {!! json_encode(collect($benchmarks)->pluck('redis_miss')) !!};
const rHit    = {!! json_encode(collect($benchmarks)->pluck('redis_hit')) !!};

new Chart(document.getElementById('benchChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'MySQL Direct (ms)',
                data: mysql,
                backgroundColor: 'rgba(255,68,102,0.7)',
                borderRadius: 5
            },
            {
                label: 'Redis MISS (ms)',
                data: rMiss,
                backgroundColor: 'rgba(255,140,66,0.6)',
                borderRadius: 5
            },
            {
                label: 'Redis HIT (ms)',
                data: rHit,
                backgroundColor: 'rgba(0,212,170,0.7)',
                borderRadius: 5
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top' }
        },
        scales: {
            y: {
                grid: { color: 'rgba(255,255,255,0.05)' },
                title: { display: true, text: 'Response Time (ms)', color: '#8888aa' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush

@else
<div class="card-cupid p-5 text-center">
    <i class="bi bi-speedometer2" style="font-size:3.5rem;color:var(--muted);opacity:0.3;display:block;margin-bottom:1rem"></i>
    <p style="color:var(--muted)">Klik <strong>"Jalankan Benchmark"</strong> untuk mengukur dan membandingkan performa <strong>MySQL vs Redis</strong></p>
    <div class="row g-2 mt-3" style="max-width:600px;margin:0 auto;text-align:left">
        @foreach([
            ['icon'=>'bi-database','label'=>'MySQL Direct','desc'=>'Query langsung ke MySQL tanpa cache'],
            ['icon'=>'bi-cloud-slash','label'=>'Redis MISS','desc'=>'Request pertama — data disimpan ke Redis'],
            ['icon'=>'bi-lightning-fill','label'=>'Redis HIT','desc'=>'Request berikutnya — data dari Redis cache'],
        ] as $item)
        <div class="col-12">
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:0.6rem 0.85rem;font-size:0.82rem;color:var(--muted);display:flex;align-items:center;gap:0.75rem">
                <i class="bi {{ $item['icon'] }}" style="color:#e84393;font-size:1.1rem"></i>
                <div><strong style="color:var(--text)">{{ $item['label'] }}</strong> — {{ $item['desc'] }}</div>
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
