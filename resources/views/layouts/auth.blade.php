<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | DevQuest Lite</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/devquest.css') }}" rel="stylesheet">
</head>
<body>
    <div class="qd-auth">
        <div class="qd-auth-card">

            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="dq-brand fs-2">&lt;/&gt; DevQuest</a>
                <p class="text-secondary mt-2 mb-0">@yield('subtitle')</p>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>