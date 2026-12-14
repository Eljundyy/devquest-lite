@extends('layouts.devquest')

@section('title', $challenge->title)

@section('content')
    <div class="dq-narrow">

        <a href="{{ route('challenges.index') }}" class="text-decoration-none small">&larr; Back to challenges</a>

        <div class="card mt-3">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <h1 class="h3 mb-0">{{ $challenge->title }}</h1>
                    <div class="d-flex gap-2">
                        <span class="badge text-bg-{{ $challenge->difficultyBadge() }}">{{ $challenge->difficulty }}</span>
                        <span class="badge text-bg-primary">{{ $challenge->points }} pts</span>
                    </div>
                </div>

                <p class="dq-pre">{{ $challenge->description }}</p>

                @if (auth()->user()->isAdmin())
                    <hr>
                    <p class="mb-1 text-secondary small">Correct answer (admin only)</p>
                    <p><code>{{ $challenge->correct_answer }}</code></p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('challenges.edit', $challenge) }}" class="btn btn-outline-secondary">Edit</a>

                        <form action="{{ route('challenges.destroy', $challenge) }}" method="POST"
                              onsubmit="return confirm('Delete this challenge? Its submissions will be deleted too.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                @else
                    <hr>
                    <p class="text-secondary mb-0">The answer form will appear here in Phase 6.</p>
                @endif

            </div>
        </div>
    </div>
@endsection