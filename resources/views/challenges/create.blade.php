@extends('layouts.devquest')

@section('title', 'New challenge')

@section('content')
    <div class="dq-narrow">
        <h1 class="h3 mb-4">Create a challenge</h1>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('challenges.store') }}" method="POST">
                    @csrf

                    @include('challenges._form', ['challenge' => new \App\Models\Challenge()])
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Create challenge</button>
                        <a href="{{ route('challenges.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection