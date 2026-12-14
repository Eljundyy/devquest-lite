@extends('layouts.devquest')

@section('title', 'Leaderboard')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Leaderboard</h1>
        <p class="text-secondary mb-0">Top students, ranked by points.</p>
    </div>

    {{-- Students see their own rank --}}
    @if ($myRank)
        <div class="card mb-4">
            <div class="card-body p-4 d-flex flex-wrap gap-5">
                <div>
                    <div class="dq-stat-label">Your rank</div>
                    <div class="dq-stat-value dq-stat-accent">#{{ $myRank }}</div>
                </div>
                <div>
                    <div class="dq-stat-label">Your points</div>
                    <div class="dq-stat-value">{{ auth()->user()->points }}</div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 90px;">Rank</th>
                        <th>Student</th>
                        <th class="text-end pe-4">Points</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr class="{{ $student->id === auth()->id() ? 'dq-me' : '' }}">
                            <td class="ps-4">
                                @if ($student->rank <= 3)
                                    <span class="dq-rank">{{ $student->rank }}</span>
                                @else
                                    {{ $student->rank }}
                                @endif
                            </td>
                            <td>
                                {{ $student->name }}
                                @if ($student->id === auth()->id())
                                    <span class="badge text-bg-primary ms-1">You</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 fw-semibold">{{ $student->points }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-secondary py-4">
                                No students yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection