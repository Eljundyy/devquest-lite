@extends('layouts.devquest')

@section('title', 'My submissions')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">My submissions</h1>
        <p class="text-secondary mb-0">Every answer you have submitted.</p>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Challenge</th>
                        <th>Your answer</th>
                        <th>Result</th>
                        <th class="pe-4">Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($submissions as $submission)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('challenges.show', $submission->challenge) }}"
                                   class="text-decoration-none">{{ $submission->challenge->title }}</a>
                            </td>
                            <td><code>{{ $submission->answer }}</code></td>
                            <td>
                                @if ($submission->is_correct)
                                    <span class="badge text-bg-success">Correct</span>
                                @else
                                    <span class="badge text-bg-danger">Incorrect</span>
                                @endif
                            </td>
                            <td class="pe-4 text-secondary small">
                                {{ $submission->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">
                                You haven't answered any challenges yet.
                                <a href="{{ route('challenges.index') }}">Browse challenges</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $submissions->links('pagination::bootstrap-5') }}
    </div>

@endsection