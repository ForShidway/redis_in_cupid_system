@extends('layouts.app')
@section('title', 'Search & Filter')

@section('content')
{{-- Filter Form --}}
<div class="card-cupid mb-4">
    <div class="card-header-cupid">
        <i class="bi bi-funnel" style="color:#e84393"></i> Filter Pasangan
    </div>
    <div class="p-3">
        <form method="GET" action="{{ route('pairs.search') }}">
            <div class="row g-3">
                {{-- Person A --}}
                <div class="col-12">
                    <div style="color:#e84393;font-size:0.78rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.5rem">
                        👤 Person A
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-dark">Lokasi A</label>
                    <select name="a_location" class="form-select form-select-dark">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ request('a_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-dark">Career Field A</label>
                    <select name="a_career_field" class="form-select form-select-dark">
                        <option value="">Semua Karier</option>
                        @foreach($careerFields as $career)
                            <option value="{{ $career }}" {{ request('a_career_field') == $career ? 'selected' : '' }}>{{ $career }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label-dark">Umur Min (A)</label>
                    <input type="number" name="a_age_min" class="form-control form-control-dark"
                           value="{{ request('a_age_min') }}" placeholder="18" min="18" max="80">
                </div>
                <div class="col-md-2">
                    <label class="form-label-dark">Umur Max (A)</label>
                    <input type="number" name="a_age_max" class="form-control form-control-dark"
                           value="{{ request('a_age_max') }}" placeholder="60" min="18" max="80">
                </div>
                <div class="col-md-2">
                    <label class="form-label-dark">Love Language A</label>
                    <select name="love_language_a" class="form-select form-select-dark">
                        <option value="">Semua</option>
                        @foreach($loveLanguages as $ll)
                            <option value="{{ $ll }}" {{ request('love_language_a') == $ll ? 'selected' : '' }}>{{ $ll }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Person B --}}
                <div class="col-12">
                    <div style="color:#9b6bff;font-size:0.78rem;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:0.5rem">
                        👤 Person B
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label-dark">Lokasi B</label>
                    <select name="b_location" class="form-select form-select-dark">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ request('b_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label-dark">Career Field B</label>
                    <select name="b_career_field" class="form-select form-select-dark">
                        <option value="">Semua Karier</option>
                        @foreach($careerFields as $career)
                            <option value="{{ $career }}" {{ request('b_career_field') == $career ? 'selected' : '' }}>{{ $career }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Global --}}
                <div class="col-md-2">
                    <label class="form-label-dark">Status</label>
                    <select name="compatible" class="form-select form-select-dark">
                        <option value="">Semua</option>
                        <option value="1" {{ request('compatible') === '1' ? 'selected' : '' }}>Compatible</option>
                        <option value="0" {{ request('compatible') === '0' ? 'selected' : '' }}>Not Compatible</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label-dark">Score Min</label>
                    <input type="number" name="score_min" class="form-control form-control-dark"
                           value="{{ request('score_min') }}" placeholder="0" step="0.1" min="0" max="100">
                </div>
                <div class="col-md-2">
                    <label class="form-label-dark">Score Max</label>
                    <input type="number" name="score_max" class="form-control form-control-dark"
                           value="{{ request('score_max') }}" placeholder="100" step="0.1" min="0" max="100">
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-pink px-4">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('pairs.search') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Results --}}
@if(request()->hasAny(['a_location','b_location','a_career_field','b_career_field','compatible','a_age_min','a_age_max','score_min','score_max','love_language_a']))
<div class="d-flex justify-content-between align-items-center mb-2">
    <span style="color:var(--muted);font-size:0.85rem">
        Ditemukan: <strong style="color:var(--text)">{{ number_format($results->total()) }}</strong> pasangan
    </span>
</div>

<div class="card-cupid">
    <div class="table-responsive">
        <table class="table table-cupid mb-0">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Person A</th>
                    <th>Person B</th>
                    <th>Score</th>
                    <th>Status</th>
                    <th>Lama Hub.</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($results as $pair)
                <tr>
                    <td style="color:var(--muted)">{{ $pair->pair_id }}</td>
                    <td>
                        <div style="font-size:0.82rem;font-weight:500">{{ $pair->a_age }}th · {{ $pair->a_career_field }}</div>
                        <div style="color:var(--muted);font-size:0.75rem">{{ $pair->a_location }} · {{ $pair->a_love_language }}</div>
                    </td>
                    <td>
                        <div style="font-size:0.82rem;font-weight:500">{{ $pair->b_age }}th · {{ $pair->b_career_field }}</div>
                        <div style="color:var(--muted);font-size:0.75rem">{{ $pair->b_location }} · {{ $pair->b_love_language }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="score-bar" style="width:55px">
                                <div class="score-fill" style="width:{{ $pair->compatibility_score }}%"></div>
                            </div>
                            <span style="font-size:0.82rem;font-weight:600">{{ $pair->compatibility_score }}</span>
                        </div>
                    </td>
                    <td>
                        @if($pair->compatible)
                            <span class="badge badge-compatible px-2 py-1">Compatible</span>
                        @else
                            <span class="badge badge-incompatible px-2 py-1">Not Compatible</span>
                        @endif
                    </td>
                    <td style="color:var(--muted);font-size:0.82rem">{{ $pair->relationship_longevity_months }} bln</td>
                    <td>
                        <a href="{{ route('pairs.show', $pair->pair_id) }}" class="btn btn-sm btn-pink">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:var(--muted)">
                        Tidak ada hasil ditemukan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">
    {{ $results->links() }}
</div>
@else
<div class="text-center py-5" style="color:var(--muted)">
    <i class="bi bi-search" style="font-size:3rem;display:block;margin-bottom:1rem;opacity:0.3"></i>
    <p>Gunakan filter di atas untuk mencari pasangan</p>
</div>
@endif
@endsection
