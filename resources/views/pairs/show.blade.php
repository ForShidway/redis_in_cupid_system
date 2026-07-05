@extends('layouts.app')
@section('title', 'Detail Pasangan #' . $pair->pair_id)

@section('content')
<div class="mb-3">
    <a href="{{ route('pairs.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

{{-- Header --}}
<div class="card-cupid mb-3 p-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h5 class="mb-0 fw-700">Pasangan #{{ $pair->pair_id }}</h5>
            <small style="color:var(--muted)">ID: {{ $pair->id }}</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-center">
                <div style="font-size:2rem;font-weight:700;
                    background:linear-gradient(135deg,#e84393,#6c3aff);
                    -webkit-background-clip:text;-webkit-text-fill-color:transparent;
                    background-clip:text">
                    {{ $pair->compatibility_score }}
                </div>
                <small style="color:var(--muted)">Compatibility Score</small>
            </div>
            <div>
                @if($pair->compatible)
                    <span class="badge badge-compatible px-3 py-2" style="font-size:0.85rem">
                        💚 Compatible
                    </span>
                @else
                    <span class="badge badge-incompatible px-3 py-2" style="font-size:0.85rem">
                        💔 Not Compatible
                    </span>
                @endif
            </div>
            <div class="text-center">
                <div style="font-size:1.5rem;font-weight:700;color:#ff8c42">
                    {{ $pair->relationship_longevity_months }}
                </div>
                <small style="color:var(--muted)">Bulan Hubungan</small>
            </div>
        </div>
    </div>
    <div class="mt-2">
        <div class="score-bar" style="height:8px">
            <div class="score-fill" style="width:{{ $pair->compatibility_score }}%"></div>
        </div>
    </div>
</div>

{{-- A vs B --}}
<div class="row g-3">

    {{-- Person A --}}
    <div class="col-md-6">
        <div class="card-cupid h-100">
            <div class="card-header-cupid" style="background:rgba(232,67,147,0.08)">
                <i class="bi bi-person-circle" style="color:#e84393;font-size:1.1rem"></i>
                <span>Person A</span>
                <span class="ms-auto badge" style="background:rgba(232,67,147,0.2);color:#e84393">A</span>
            </div>
            <div class="p-3">
                <table class="table table-cupid mb-0" style="font-size:0.82rem">
                    <tbody>
                        <tr><td style="color:var(--muted);width:50%">Umur</td><td><strong>{{ $pair->a_age }} tahun</strong></td></tr>
                        <tr><td style="color:var(--muted)">Pendidikan</td><td>{{ \App\Models\CouplePair::educationLabel($pair->a_education) }} (Level {{ $pair->a_education }})</td></tr>
                        <tr><td style="color:var(--muted)">Lokasi</td><td>{{ $pair->a_location }}</td></tr>
                        <tr><td style="color:var(--muted)">Bidang Karier</td><td>{{ $pair->a_career_field }}</td></tr>
                        <tr><td style="color:var(--muted)">Ambisi Karier</td><td>{{ $pair->a_career_ambition }}</td></tr>
                        <tr><td style="color:var(--muted)">Love Language</td><td><span class="badge" style="background:rgba(232,67,147,0.15);color:#e84393">{{ $pair->a_love_language }}</span></td></tr>
                        <tr><td colspan="2"><hr style="border-color:var(--border);margin:0.4rem 0"></td></tr>
                        <tr><td style="color:var(--muted)">Openness</td><td>{{ $pair->a_openness }}</td></tr>
                        <tr><td style="color:var(--muted)">Extraversion</td><td>{{ $pair->a_extraversion }}</td></tr>
                        <tr><td style="color:var(--muted)">Agreeableness</td><td>{{ $pair->a_agreeableness }}</td></tr>
                        <tr><td style="color:var(--muted)">Conscientiousness</td><td>{{ $pair->a_conscientiousness }}</td></tr>
                        <tr><td style="color:var(--muted)">Chronotype</td><td>{{ $pair->a_chronotype }}</td></tr>
                        <tr><td style="color:var(--muted)">Spontaneity</td><td>{{ $pair->a_spontaneity }}</td></tr>
                        <tr><td style="color:var(--muted)">Emotional Express.</td><td>{{ $pair->a_emotional_expressiveness }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Person B --}}
    <div class="col-md-6">
        <div class="card-cupid h-100">
            <div class="card-header-cupid" style="background:rgba(108,58,255,0.08)">
                <i class="bi bi-person-circle" style="color:#9b6bff;font-size:1.1rem"></i>
                <span>Person B</span>
                <span class="ms-auto badge" style="background:rgba(108,58,255,0.2);color:#9b6bff">B</span>
            </div>
            <div class="p-3">
                <table class="table table-cupid mb-0" style="font-size:0.82rem">
                    <tbody>
                        <tr><td style="color:var(--muted);width:50%">Umur</td><td><strong>{{ $pair->b_age }} tahun</strong></td></tr>
                        <tr><td style="color:var(--muted)">Pendidikan</td><td>{{ \App\Models\CouplePair::educationLabel($pair->b_education) }} (Level {{ $pair->b_education }})</td></tr>
                        <tr><td style="color:var(--muted)">Lokasi</td><td>{{ $pair->b_location }}</td></tr>
                        <tr><td style="color:var(--muted)">Bidang Karier</td><td>{{ $pair->b_career_field }}</td></tr>
                        <tr><td style="color:var(--muted)">Ambisi Karier</td><td>{{ $pair->b_career_ambition }}</td></tr>
                        <tr><td style="color:var(--muted)">Love Language</td><td><span class="badge" style="background:rgba(108,58,255,0.15);color:#9b6bff">{{ $pair->b_love_language }}</span></td></tr>
                        <tr><td colspan="2"><hr style="border-color:var(--border);margin:0.4rem 0"></td></tr>
                        <tr><td style="color:var(--muted)">Openness</td><td>{{ $pair->b_openness }}</td></tr>
                        <tr><td style="color:var(--muted)">Extraversion</td><td>{{ $pair->b_extraversion }}</td></tr>
                        <tr><td style="color:var(--muted)">Agreeableness</td><td>{{ $pair->b_agreeableness }}</td></tr>
                        <tr><td style="color:var(--muted)">Conscientiousness</td><td>{{ $pair->b_conscientiousness }}</td></tr>
                        <tr><td style="color:var(--muted)">Chronotype</td><td>{{ $pair->b_chronotype }}</td></tr>
                        <tr><td style="color:var(--muted)">Spontaneity</td><td>{{ $pair->b_spontaneity }}</td></tr>
                        <tr><td style="color:var(--muted)">Emotional Express.</td><td>{{ $pair->b_emotional_expressiveness }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Radar Chart Perbandingan Personality --}}
    <div class="col-12">
        <div class="card-cupid">
            <div class="card-header-cupid">
                <i class="bi bi-diagram-3" style="color:#00d4aa"></i> Perbandingan Kepribadian (Big-5)
            </div>
            <div class="p-3" style="max-width:400px;margin:0 auto">
                <canvas id="radarChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('radarChart'), {
    type: 'radar',
    data: {
        labels: ['Openness','Extraversion','Agreeableness','Conscientiousness','Chronotype','Spontaneity','Emotional Exp.'],
        datasets: [
            {
                label: 'Person A',
                data: [{{ $pair->a_openness }}, {{ $pair->a_extraversion }}, {{ $pair->a_agreeableness }},
                       {{ $pair->a_conscientiousness }}, {{ $pair->a_chronotype }}, {{ $pair->a_spontaneity }},
                       {{ $pair->a_emotional_expressiveness }}],
                backgroundColor: 'rgba(232,67,147,0.15)',
                borderColor: '#e84393',
                pointBackgroundColor: '#e84393',
            },
            {
                label: 'Person B',
                data: [{{ $pair->b_openness }}, {{ $pair->b_extraversion }}, {{ $pair->b_agreeableness }},
                       {{ $pair->b_conscientiousness }}, {{ $pair->b_chronotype }}, {{ $pair->b_spontaneity }},
                       {{ $pair->b_emotional_expressiveness }}],
                backgroundColor: 'rgba(108,58,255,0.15)',
                borderColor: '#9b6bff',
                pointBackgroundColor: '#9b6bff',
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            r: {
                min: 0, max: 1,
                grid: { color: 'rgba(255,255,255,0.08)' },
                pointLabels: { color: '#8888aa', font: { size: 11 } },
                ticks: { color: '#8888aa', backdropColor: 'transparent', stepSize: 0.2 }
            }
        },
        plugins: { legend: { labels: { color: '#e8e8f0' } } }
    }
});
</script>
@endpush
