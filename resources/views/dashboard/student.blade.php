@extends('layouts.devquest')

@section('title', 'Dashboard')

@section('content')

    {{-- ===== Welcome ===== --}}
    <div class="mb-4">
        <h1 class="h3 mb-1">Welcome back, {{ $user->name }}!</h1>
        <p class="text-secondary mb-0">Here is how your coding journey is going.</p>
    </div>

    {{-- ===== Stat cards ===== --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Available challenges</div>
                    <div class="dq-stat-value">{{ $totalChallenges }}</div>
                    <div class="small text-secondary">Ready for you to solve</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Completed</div>
                    <div class="dq-stat-value">
                        {{ $completed }}
                        <span class="fs-5 text-secondary">/ {{ $totalChallenges }}</span>
                    </div>
                    <div class="progress my-2" role="progressbar"
                         aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $percent }}%"></div>
                    </div>
                    <div class="small text-secondary">{{ $correct }} answered correctly</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Total points</div>
                    <div class="dq-stat-value dq-stat-accent">{{ $user->points }}</div>
                    <div class="small text-secondary">Earned from correct answers</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ===== Next up ===== --}}
    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Next up</h2>
                <a href="{{ route('challenges.index') }}" class="small text-decoration-none">All challenges &rarr;</a>
            </div>

            <ul class="list-group list-group-flush">
                @forelse ($nextChallenges as $challenge)
                    <li class="list-group-item px-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <a href="{{ route('challenges.show', $challenge) }}"
                               class="fw-semibold text-decoration-none">{{ $challenge->title }}</a>
                            <span class="badge text-bg-{{ $challenge->difficultyBadge() }} ms-2">{{ $challenge->difficulty }}</span>
                        </div>
                        <span class="text-secondary small">{{ $challenge->points }} pts</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-secondary">
                        Nothing left to do right now. You have answered every available challenge!
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

@endsection