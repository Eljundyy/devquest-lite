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

                    {{-- ===== ADMIN VIEW ===== --}}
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

                    {{-- ===== STUDENT VIEW ===== --}}
                    <hr>

                    @if ($submission)

                        {{-- The student already answered: show their result --}}
                        <h2 class="h5">Your submission</h2>
                        <p class="mb-1 text-secondary small">Your answer</p>
                        <p><code>{{ $submission->answer }}</code></p>

                        @if ($submission->is_correct)
                            <div class="alert alert-success mb-0">
                                Correct! You solved this challenge and earned {{ $challenge->points }} points.
                            </div>
                        @else
                            <div class="alert alert-danger mb-0">Incorrect. This challenge is closed for you.</div>
                        @endif

                    @else

                        {{-- Not answered yet: show the form --}}
                        <h2 class="h5">Your answer</h2>
                        <p class="text-secondary small">You only get one attempt, so double-check before submitting.</p>

                        <form action="{{ route('submissions.store', $challenge) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <input type="text" name="answer"
                                       class="form-control @error('answer') is-invalid @enderror"
                                       value="{{ old('answer') }}"
                                       placeholder="Type your answer"
                                       autocomplete="off">
                                @error('answer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Submit answer</button>
                        </form>

                    @endif

                @endif

            </div>
        </div>
    </div>
@endsection