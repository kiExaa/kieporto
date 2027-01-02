<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="layout">
    <aside class="sidebar" id="sidebar" aria-label="Menu admin">
        <a class="brand" href="{{ route('admin.dashboard') }}">Kieporto Admin</a>

        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">Dashboard</a>

        <div class="nav-sep"></div>

        @foreach (config('admin_menu') as $item)
            @if (Route::has($item['route']))
                <a class="nav-link {{ request()->routeIs(\Illuminate\Support\Str::beforeLast($item['route'], '.') . '.*') ? 'active' : '' }}"
                   href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
            @else
                <span class="nav-link disabled" aria-disabled="true">{{ $item['label'] }}</span>
            @endif
        @endforeach

        <div class="nav-sep"></div>

        <a class="nav-link" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat website</a>

        <form class="logout" method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="nav-link" type="submit">Logout</button>
        </form>
    </aside>

    <div>
        <div class="topbar">
            <button type="button" id="menu-toggle" aria-controls="sidebar" aria-expanded="false">Menu</button>
            <strong>@yield('title', 'Admin')</strong>
        </div>

        <main class="main">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    const toggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    toggle.addEventListener('click', () => {
        const open = sidebar.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open);
    });
</script>
</body>
</html>