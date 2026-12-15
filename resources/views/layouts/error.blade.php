<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') @yield('title') | DevQuest Lite</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/devquest.css') }}" rel="stylesheet">
</head>
<body>
    <div class="dq-auth">
        <div class="text-center">
            <div class="display-1 fw-bold dq-stat-accent">@yield('code')</div>
            <h1 class="h3 mb-2">@yield('title')</h1>
            <p class="text-secondary mb-4">@yield('message')</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Back to home</a>
        </div>
    </div>
</body>
</html>