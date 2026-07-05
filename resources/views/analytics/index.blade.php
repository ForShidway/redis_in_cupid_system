@extends('layouts.app')
@section('title', 'Analytics')

@push('styles')
<style>.chart-h { height: 280px; }</style>
@endpush

@section('content')
<div class="row g-3">

    {{-- Score Distribution --}}
    <div class="col-md-8">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-bar-chart" style="color:#e84393"></i> Distribusi Compatibility Score
            </div>
            <div class="p-3"><div class="chart-h"><canvas id="scoreChart"></canvas></div></div>
        </div>
    </div>

    {{-- Compatible Donut --}}
    <div class="col-md-4">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-pie-chart" style="color:#00d4aa"></i> Persentase Kompatibilitas
            </div>
            <div class="p-3"><div class="chart-h"><canvas id="compatChart"></canvas></div></div>
        </div>
    </div>

    {{-- Love Language A --}}
    <div class="col-md-6">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-chat-heart" style="color:#ff8c42"></i> Love Language — Person A
            </div>
            <div class="p-3"><div class="chart-h"><canvas id="loveLangAChart"></canvas></div></div>
        </div>
    </div>

    {{-- Love Language B --}}
    <div class="col-md-6">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-chat-heart-fill" style="color:#9b6bff"></i> Love Language — Person B
            </div>
            <div class="p-3"><div class="chart-h"><canvas id="loveLangBChart"></canvas></div></div>
        </div>
    </div>

    {{-- Avg Score by Career --}}
    <div class="col-md-7">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-briefcase" style="color:#6c3aff"></i> Rata-rata Score per Career Field
            </div>
            <div class="p-3"><div class="chart-h"><canvas id="careerScoreChart"></canvas></div></div>
        </div>
    </div>

    {{-- Longevity Distribution --}}
    <div class="col-md-5">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-calendar-heart" style="color:#ff4466"></i> Distribusi Lama Hubungan
            </div>
            <div class="p-3"><div class="chart-h"><canvas id="longevityChart"></canvas></div></div>
        </div>
    </div>

    {{-- Top Compatible Careers --}}
    <div class="col-12">
        <div class="card-cupid">
            <div class="card-header-cupid">
                <i class="bi bi-trophy" style="color:#ff8c42"></i> Top Career Field (Compatible Pairs)
            </div>
            <div class="p-3"><div style="height:200px"><canvas id="topCareerChart"></canvas></div></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#8888aa';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';
const C = ['#e84393','#6c3aff','#00d4aa','#ff8c42','#ff4466','#9b6bff','#00b4d8','#f77f00','#22c55e','#ef4444'];

// Score Distribution
new Chart(document.getElementById('scoreChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($scoreDist->map(fn($r) => $r->bucket . '-' . ($r->bucket+10))) !!},
        datasets: [{ label: 'Jumlah Pasangan',
            data: {!! json_encode($scoreDist->pluck('total')) !!},
            backgroundColor: C[0], borderRadius: 4 }]
    },
    options: { responsive:true, maintainAspectRatio:false,
        plugins: { legend:{display:false} },
        scales: { y:{grid:{color:'rgba(255,255,255,0.05)'}}, x:{grid:{display:false}} } }
});

// Compatible
new Chart(document.getElementById('compatChart'), {
    type: 'doughnut',
    data: {
        labels: ['Compatible','Not Compatible'],
        datasets:[{ data:[{{ $compatibleRate['compatible'] }},{{ $compatibleRate['not_compatible'] }}],
            backgroundColor:['#00d4aa','#ff4466'], borderColor:'#1a1a2e', borderWidth:4 }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}} }
});

// Love Language A
new Chart(document.getElementById('loveLangAChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($loveLangA->pluck('a_love_language')) !!},
        datasets:[{ data:{!! json_encode($loveLangA->pluck('total')) !!},
            backgroundColor:C, borderColor:'#1a1a2e', borderWidth:3 }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}} }
});

// Love Language B
new Chart(document.getElementById('loveLangBChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($loveLangB->pluck('b_love_language')) !!},
        datasets:[{ data:{!! json_encode($loveLangB->pluck('total')) !!},
            backgroundColor:C.slice().reverse(), borderColor:'#1a1a2e', borderWidth:3 }]
    },
    options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}} }
});

// Avg Score by Career
new Chart(document.getElementById('careerScoreChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($scoreByCareer->pluck('a_career_field')) !!},
        datasets:[{ label:'Avg Score',
            data: {!! json_encode($scoreByCareer->map(fn($r) => round($r->avg_score,2))) !!},
            backgroundColor: C, borderRadius:6 }]
    },
    options: { indexAxis:'y', responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{ x:{min:50,grid:{color:'rgba(255,255,255,0.05)'}}, y:{grid:{display:false}} } }
});

// Longevity
new Chart(document.getElementById('longevityChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($longevityDist->map(fn($r) => $r->bucket . '-' . ($r->bucket+12) . ' bln')) !!},
        datasets:[{ label:'Jumlah',
            data:{!! json_encode($longevityDist->pluck('total')) !!},
            backgroundColor:C[4], borderRadius:4 }]
    },
    options: { responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{y:{grid:{color:'rgba(255,255,255,0.05)'}},x:{grid:{display:false}}} }
});

// Top Compatible Careers
new Chart(document.getElementById('topCareerChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topCompatibleCareers->pluck('a_career_field')) !!},
        datasets:[{ label:'Compatible Pairs',
            data:{!! json_encode($topCompatibleCareers->pluck('total')) !!},
            backgroundColor:C[2], borderRadius:6 }]
    },
    options: { responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{y:{grid:{color:'rgba(255,255,255,0.05)'}},x:{grid:{display:false}}} }
});
</script>
@endpush
