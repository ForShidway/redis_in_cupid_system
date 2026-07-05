@extends('layouts.app')
@section('title', 'Browse Data Pasangan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-600">Semua Pasangan</h5>
        <small style="color:var(--muted)">Total: {{ number_format($pairs->total()) }} pasangan</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pairs.index', ['compatible' => 1]) }}"
           class="btn btn-sm {{ request('compatible') == '1' ? 'btn-pink' : 'btn-outline-secondary' }}">
            ✓ Compatible
        </a>
        <a href="{{ route('pairs.index', ['compatible' => 0]) }}"
           class="btn btn-sm {{ request('compatible') == '0' ? 'btn-pink' : 'btn-outline-secondary' }}">
            ✗ Not Compatible
        </a>
        <a href="{{ route('pairs.index') }}"
           class="btn btn-sm {{ !request('compatible') ? 'btn-pink' : 'btn-outline-secondary' }}">
            Semua
        </a>
    </div>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pairs as $pair)
                <tr>
                    <td><span style="color:var(--muted)">{{ $pair->pair_id }}</span></td>
                    <td>
                        <div class="fw-500" style="font-size:0.82rem">
                            {{ $pair->a_age }}th · {{ $pair->a_career_field }}
                        </div>
                        <div style="color:var(--muted);font-size:0.75rem">
                            {{ $pair->a_location }} · {{ $pair->a_love_language }}
                        </div>
                    </td>
                    <td>
                        <div class="fw-500" style="font-size:0.82rem">
                            {{ $pair->b_age }}th · {{ $pair->b_career_field }}
                        </div>
                        <div style="color:var(--muted);font-size:0.75rem">
                            {{ $pair->b_location }} · {{ $pair->b_love_language }}
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="score-bar" style="width:60px">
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
                    <td>
                        <span style="color:var(--muted);font-size:0.82rem">
                            {{ $pair->relationship_longevity_months }} bln
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('pairs.show', $pair->pair_id) }}"
                           class="btn btn-sm btn-pink px-3">
                           <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:var(--muted)">
                        <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>
                        Tidak ada data
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $pairs->links() }}
</div>
@endsection
