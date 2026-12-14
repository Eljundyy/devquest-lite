<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DevQuest') | DevQuest Lite</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/devquest.css') }}" rel="stylesheet">
</head>
<body>
<div class="dq-shell">

    {{-- ========== SIDEBAR ========== --}}
    <aside class="dq-sidebar-col">
        <div class="offcanvas-lg offcanvas-start dq-sidebar" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">

            <div class="offcanvas-header d-lg-none">
                <h5 class="offcanvas-title" id="sidebarLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">

                <a href="{{ route('dashboard') }}" class="dq-brand d-none d-lg-block mb-4">&lt;/&gt; DevQuest</a>

                <nav class="nav flex-column gap-1">
                    <a class="dq-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">Dashboard</a>

                    <a class="dq-link {{ request()->routeIs('challenges.index', 'challenges.show', 'challenges.edit') ? 'active' : '' }}"
                       href="{{ route('challenges.index') }}">Challenges</a>

                    @if (auth()->user()->isAdmin())
                        <a class="dq-link {{ request()->routeIs('challenges.create') ? 'active' : '' }}"
                           href="{{ route('challenges.create') }}">+ New challenge</a>
                    @endif

                    <a class="dq-link {{ request()->routeIs('leaderboard.index') ? 'active' : '' }}"
                       href="{{ route('leaderboard.index') }}">Leaderboard</a>

                    @if (auth()->user()->isAdmin())
                        <a class="dq-link {{ request()->routeIs('admin.submissions.index') ? 'active' : '' }}"
                           href="{{ route('admin.submissions.index') }}">All submissions</a>
                    @else
                        <a class="dq-link {{ request()->routeIs('submissions.index') ? 'active' : '' }}"
                           href="{{ route('submissions.index') }}">My submissions</a>
                    @endif

                    <a class="dq-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
                       href="{{ route('profile.edit') }}">Profile</a>
                </nav>

                <div class="mt-auto pt-3 border-top">
                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="small text-secondary mb-2">
                        {{ ucfirst(auth()->user()->role) }} &middot; {{ auth()->user()->points }} pts
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Log out</button>
                    </form>
                </div>

            </div>
        </div>
    </aside>

    {{-- ========== MAIN AREA ========== --}}
    <div class="dq-main">

        {{-- Top bar, only visible on phones/tablets --}}
        <header class="dq-topbar d-lg-none">
            <button class="btn btn-outline-secondary btn-sm" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                &#9776; Menu
            </button>
            <span class="dq-brand">&lt;/&gt; DevQuest</span>
        </header>

        <main class="p-3 p-md-4">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>