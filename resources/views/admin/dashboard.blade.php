@extends('layouts.devquest')

@section('title', 'Admin dashboard')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Admin dashboard</h1>
        <p class="text-secondary mb-0">An overview of DevQuest Lite.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Challenges</div>
                    <div class="dq-stat-value">{{ $totalChallenges }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Students</div>
                    <div class="dq-stat-value">{{ $totalStudents }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Submissions</div>
                    <div class="dq-stat-value">{{ $totalSubmissions }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="dq-stat-label">Correct rate</div>
                    <div class="dq-stat-value dq-stat-accent">{{ $correctRate }}%</div>
                </div>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Quick actions</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('challenges.index') }}" class="btn btn-primary">Manage challenges</a>
                <a href="{{ route('challenges.create') }}" class="btn btn-outline-secondary">+ New challenge</a>
                <a href="{{ route('admin.submissions.index') }}" class="btn btn-outline-secondary">View all submissions</a>
            </div>
        </div>
    </div>

@endsection