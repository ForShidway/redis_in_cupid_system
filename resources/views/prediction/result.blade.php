@extends('layouts.app')
@section('title', 'Hasil Prediksi')

@section('content')
<div class="mb-3">
    <a href="{{ route('prediction') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Prediksi Baru
    </a>
</div>

<div class="row g-3 justify-content-center">
    {{-- Result Card --}}
    <div class="col-md-8">
        <div class="card-cupid text-center p-4">
            <div class="mb-2" style="font-size:0.78rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted)">
                Hasil Prediksi ML
            </div>

            {{-- Compatible Status --}}
            <div class="mb-3">
                @if($result['compatible'])
                    <div style="font-size:4rem">💚</div>
                    <h3 style="color:#00d4aa;font-weight:700">COMPATIBLE</h3>
                @else
                    <div style="font-size:4rem">💔</div>
                    <h3 style="color:#ff4466;font-weight:700">NOT COMPATIBLE</h3>
                @endif
            </div>

            {{-- Score --}}
            <div class="mb-3">
                <div style="font-size:3.5rem;font-weight:800;
                    background:linear-gradient(135deg,#e84393,#6c3aff);
                    -webkit-background-clip:text;-webkit-text-fill-color:transparent;
                    background-clip:text;line-height:1">
                    {{ number_format($result['compatibility_score'], 1) }}
                </div>
                <div style="color:var(--muted);font-size:0.85rem">Compatibility Score / 100</div>
                <div class="score-bar mt-2" style="height:10px;max-width:300px;margin:0.5rem auto">
                    <div class="score-fill" style="width:{{ $result['compatibility_score'] }}%"></div>
                </div>
            </div>

            {{-- Longevity --}}
            <div class="stat-card orange mx-auto" style="max-width:250px;text-align:center">
                <div class="stat-icon mx-auto" style="background:rgba(255,140,66,0.15)">
                    <i class="bi bi-calendar-heart" style="color:#ff8c42"></i>
                </div>
                <div class="stat-value" style="color:#ff8c42">
                    {{ $result['longevity_months'] }}
                    <small style="font-size:1rem">bulan</small>
                </div>
                <div class="stat-label">Estimasi Lama Hubungan</div>
                <div style="font-size:0.75rem;color:var(--muted);margin-top:0.25rem">
                    ≈ {{ round($result['longevity_months'] / 12, 1) }} tahun
                </div>
            </div>

            @if(isset($result['model_info']))
            <div class="mt-3 alert alert-dark-info" style="text-align:left;font-size:0.8rem">
                <i class="bi bi-info-circle me-1"></i>
                Model: {{ $result['model_info'] }}
            </div>
            @endif
        </div>
    </div>

    {{-- Input Summary --}}
    <div class="col-md-4">
        <div class="card-cupid h-100">
            <div class="card-header-cupid">
                <i class="bi bi-clipboard-data" style="color:#6c3aff"></i> Input Digunakan
            </div>
            <div class="p-3">
                <div style="font-size:0.75rem;font-weight:700;color:#e84393;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem">Person A</div>
                <table class="table table-cupid mb-2" style="font-size:0.78rem">
                    <tbody>
                        <tr><td style="color:var(--muted)">Umur</td><td>{{ $input['a_age'] }} th</td></tr>
                        <tr><td style="color:var(--muted)">Lokasi</td><td>{{ $input['a_location'] }}</td></tr>
                        <tr><td style="color:var(--muted)">Karier</td><td>{{ $input['a_career_field'] }}</td></tr>
                        <tr><td style="color:var(--muted)">Love Language</td><td>{{ $input['a_love_language'] }}</td></tr>
                    </tbody>
                </table>
                <div style="font-size:0.75rem;font-weight:700;color:#9b6bff;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem">Person B</div>
                <table class="table table-cupid mb-0" style="font-size:0.78rem">
                    <tbody>
                        <tr><td style="color:var(--muted)">Umur</td><td>{{ $input['b_age'] }} th</td></tr>
                        <tr><td style="color:var(--muted)">Lokasi</td><td>{{ $input['b_location'] }}</td></tr>
                        <tr><td style="color:var(--muted)">Karier</td><td>{{ $input['b_career_field'] }}</td></tr>
                        <tr><td style="color:var(--muted)">Love Language</td><td>{{ $input['b_love_language'] }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
