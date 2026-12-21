<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HackArena — веб-платформа для хакатонов</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') . '?v=' . filemtime(public_path('css/app.css')) }}">
    @stack('styles')
</head>
<body>

<!-- Topbar -->
<nav class="topbar">
    <div class="container">
        <a href="{{ url('/') }}" class="brand">
            <span class="mark">H</span>
            <span>hackarena</span>
        </a>

        <div class="nav-links">
            <a href="{{ url('/') }}">Оборот</a>
            <a href="{{ route('hackathons.index') }}" class="{{ Request::routeIs('hackathons.*') ? 'active' : '' }}">Хакатоны <span class="badge" style="font-size:0.65rem;margin-left:6px;">{{ \App\Models\Hackathon::count() }}</span></a>
            <a href="{{ auth()->check() ? route('team.index') : route('login') }}" class="{{ Request::routeIs('team.*') ? 'active' : '' }}">Команда</a>
            <a href="{{ route('activity') }}" class="{{ Request::routeIs('activity') ? 'active' : '' }}">Активность</a>
        </div>

        <div class="userblock">
            @auth
                <div class="avatar">{{ Str::upper(Str::substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}</div>
                <div>
                    <div style="font-size:0.9rem;font-weight:700;color:#fff;">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.75rem;color:var(--muted);">
                        @if(auth()->user()->role === 'admin') Организатор @elseif(auth()->user()->role === 'jury') Жюри @else Участник @endif
                    </div>
                </div>
                <span class="badge">{{ Str::upper(Str::substr(auth()->user()->role ?? '', 0, 2)) }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="font-size:0.85rem;color:var(--muted);background:none;border:0;cursor:pointer;">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn small">Войти</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container" style="min-height: 70vh;">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Исправьте ошибки:</strong>
            <ul style="margin:6px 0 0 20px; padding:0;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
