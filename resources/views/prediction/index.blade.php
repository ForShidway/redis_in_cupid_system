@extends('layouts.app')
@section('title', 'Prediksi Kecocokan')

@section('content')
@if(session('error'))
<div class="alert alert-dark-danger mb-3">
    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
    <div class="mt-2" style="font-size:0.82rem;opacity:0.8">
        Pastikan Python FastAPI ML Service berjalan: <code>uvicorn main:app --port 8001</code>
    </div>
</div>
@endif

<div class="card-cupid mb-3">
    <div class="card-header-cupid">
        <i class="bi bi-cpu" style="color:#6c3aff"></i> Input Atribut Pasangan
        <span class="ms-auto" style="font-size:0.75rem;color:var(--muted)">Semua nilai 0-1 untuk kepribadian</span>
    </div>
    <div class="p-3">
        <form method="POST" action="{{ route('prediction.predict') }}" id="predForm">
            @csrf

            {{-- Person A --}}
            <div class="mb-3 pb-2" style="border-bottom:1px solid var(--border)">
                <div style="color:#e84393;font-weight:700;font-size:0.82rem;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.75rem">
                    👤 Person A
                </div>
                <div class="row g-2">
                    <div class="col-md-2">
                        <label class="form-label-dark">Umur</label>
                        <input type="number" name="a_age" class="form-control form-control-dark" value="{{ old('a_age',25) }}" min="18" max="80" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label-dark">Pendidikan (1-4)</label>
                        <select name="a_education" class="form-select form-select-dark" required>
                            <option value="1" {{ old('a_education')==1?'selected':'' }}>1 - SMA</option>
                            <option value="2" {{ old('a_education',2)==2?'selected':'' }}>2 - D3/S1</option>
                            <option value="3" {{ old('a_education')==3?'selected':'' }}>3 - S2</option>
                            <option value="4" {{ old('a_education')==4?'selected':'' }}>4 - S3</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label-dark">Lokasi</label>
                        <select name="a_location" class="form-select form-select-dark" required>
                            @foreach($locations as $l)<option value="{{ $l }}" {{ old('a_location')==$l?'selected':'' }}>{{ $l }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-dark">Career Field</label>
                        <select name="a_career_field" class="form-select form-select-dark" required>
                            @foreach($careerFields as $c)<option value="{{ $c }}" {{ old('a_career_field')==$c?'selected':'' }}>{{ $c }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-dark">Love Language</label>
                        <select name="a_love_language" class="form-select form-select-dark" required>
                            @foreach($loveLanguages as $ll)<option value="{{ $ll }}" {{ old('a_love_language')==$ll?'selected':'' }}>{{ $ll }}</option>@endforeach
                        </select>
                    </div>
                    {{-- Personality A --}}
                    @foreach(['career_ambition'=>'Career Ambition','openness'=>'Openness','extraversion'=>'Extraversion','agreeableness'=>'Agreeableness','conscientiousness'=>'Conscientiousness','chronotype'=>'Chronotype','spontaneity'=>'Spontaneity','emotional_expressiveness'=>'Emotional Exp.'] as $key=>$label)
                    <div class="col-md-2 col-sm-3">
                        <label class="form-label-dark">{{ $label }}</label>
                        <input type="number" name="a_{{ $key }}" class="form-control form-control-dark"
                               value="{{ old('a_'.$key, 0.5) }}" step="0.01" min="0" max="1" required>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Person B --}}
            <div class="mb-3">
                <div style="color:#9b6bff;font-weight:700;font-size:0.82rem;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.75rem">
                    👤 Person B
                </div>
                <div class="row g-2">
                    <div class="col-md-2">
                        <label class="form-label-dark">Umur</label>
                        <input type="number" name="b_age" class="form-control form-control-dark" value="{{ old('b_age',28) }}" min="18" max="80" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label-dark">Pendidikan (1-4)</label>
                        <select name="b_education" class="form-select form-select-dark" required>
                            <option value="1" {{ old('b_education')==1?'selected':'' }}>1 - SMA</option>
                            <option value="2" {{ old('b_education',2)==2?'selected':'' }}>2 - D3/S1</option>
                            <option value="3" {{ old('b_education')==3?'selected':'' }}>3 - S2</option>
                            <option value="4" {{ old('b_education')==4?'selected':'' }}>4 - S3</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label-dark">Lokasi</label>
                        <select name="b_location" class="form-select form-select-dark" required>
                            @foreach($locations as $l)<option value="{{ $l }}" {{ old('b_location')==$l?'selected':'' }}>{{ $l }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-dark">Career Field</label>
                        <select name="b_career_field" class="form-select form-select-dark" required>
                            @foreach($careerFields as $c)<option value="{{ $c }}" {{ old('b_career_field')==$c?'selected':'' }}>{{ $c }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-dark">Love Language</label>
                        <select name="b_love_language" class="form-select form-select-dark" required>
                            @foreach($loveLanguages as $ll)<option value="{{ $ll }}" {{ old('b_love_language')==$ll?'selected':'' }}>{{ $ll }}</option>@endforeach
                        </select>
                    </div>
                    @foreach(['career_ambition'=>'Career Ambition','openness'=>'Openness','extraversion'=>'Extraversion','agreeableness'=>'Agreeableness','conscientiousness'=>'Conscientiousness','chronotype'=>'Chronotype','spontaneity'=>'Spontaneity','emotional_expressiveness'=>'Emotional Exp.'] as $key=>$label)
                    <div class="col-md-2 col-sm-3">
                        <label class="form-label-dark">{{ $label }}</label>
                        <input type="number" name="b_{{ $key }}" class="form-control form-control-dark"
                               value="{{ old('b_'.$key, 0.5) }}" step="0.01" min="0" max="1" required>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-purple px-4" id="submitBtn">
                    <i class="bi bi-magic me-1"></i> Prediksi Sekarang
                </button>
                <button type="reset" class="btn btn-outline-secondary px-4">Reset</button>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-dark-info" style="font-size:0.82rem">
    <i class="bi bi-info-circle me-2"></i>
    Prediksi menggunakan <strong>Random Forest</strong> yang dilatih dari 100.000 data pasangan CUPID.
    Pastikan ML Service berjalan di <code>http://localhost:8001</code>.
</div>

@push('scripts')
<script>
document.getElementById('predForm').addEventListener('submit', function() {
    document.getElementById('submitBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memprediksi...';
    document.getElementById('submitBtn').disabled = true;
});
</script>
@endpush
@endsection
