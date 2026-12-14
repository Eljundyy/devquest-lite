@extends('layouts.devquest')

@section('title', 'Edit challenge')

@section('content')
    <div class="dq-narrow">
        <h1 class="h3 mb-4">Edit challenge</h1>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('challenges.update', $challenge) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('challenges._form', ['challenge' => $challenge])

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Save changes</button>
                        <a href="{{ route('challenges.show', $challenge) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection