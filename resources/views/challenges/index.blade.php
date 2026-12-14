@extends('layouts.devquest')

@section('title', 'Challenges')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Challenges</h1>
            <p class="text-secondary mb-0">Pick a challenge and test your skills.</p>
        </div>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('challenges.create') }}" class="btn btn-primary">+ New challenge</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Title</th>
                        <th>Difficulty</th>
                        <th>Points</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($challenges as $challenge)
                        <tr>
                            <td class="ps-4">{{ $challenge->id }}</td>
                            <td>{{ $challenge->title }}</td>
                            <td>
                                <span class="badge text-bg-{{ $challenge->difficultyBadge() }}">
                                    {{ $challenge->difficulty }}
                                </span>
                            </td>
                            <td>{{ $challenge->points }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('challenges.show', $challenge) }}"
                                   class="btn btn-sm btn-outline-primary">View</a>

                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('challenges.edit', $challenge) }}"
                                       class="btn btn-sm btn-outline-secondary">Edit</a>

                                    <form action="{{ route('challenges.destroy', $challenge) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this challenge? Its submissions will be deleted too.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                No challenges yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $challenges->links('pagination::bootstrap-5') }}
    </div>
@endsection