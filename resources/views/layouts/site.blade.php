<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle ?? config('app.name') }}</title>
    <meta name="description" content="{{ $metaDescription ?? '' }}">
    <meta name="theme-color" content="#07131b">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle ?? config('app.name') }}">
    <meta property="og:description" content="{{ $metaDescription ?? '' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if (! empty($metaImage))
        <meta property="og:image" content="{{ $metaImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('head')
</head>
<body>
    @yield('intro')

    {{-- Lapisan background hidup (dekoratif) --}}
    <div class="bg" aria-hidden="true">
        <div class="bg-base"></div>
        <div class="orb orb-1" data-depth="0.9"><span></span></div>
        <div class="orb orb-2" data-depth="0.5"><span></span></div>
        <div class="orb orb-3" data-depth="1.3"><span></span></div>
        <canvas class="bg-canvas" id="bg-canvas"></canvas>
        <div class="bg-mouse" id="bg-mouse"></div>
    </div>

    <a class="skip-link" href="#main">Lewati ke konten</a>

    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="{{ route('home') }}">{{ $profile?->full_name ?? config('app.name') }}</a>

            <button class="nav-toggle" id="nav-toggle" type="button" aria-controls="nav-menu" aria-expanded="false">Menu</button>

            <nav aria-label="Menu utama">
                <ul class="nav-links" id="nav-menu">
                    @foreach ($nav ?? [] as $item)
                        <li><a href="{{ route('home') }}#{{ $item['id'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                    @if ($hasWorld ?? false)
                        <li><a href="{{ route('world.index') }}">World</a></li>
                    @endif
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} {{ $profile?->full_name ?? config('app.name') }}</span>

            @if (! empty($socialLinks) && $socialLinks->isNotEmpty())
                <ul class="footer-links">
                    @foreach ($socialLinks as $link)
                        @php $external = ! str_starts_with($link->url, 'mailto:'); @endphp
                        <li>
                            <a href="{{ $link->url }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif>{{ $link->platform }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </footer>

    {{-- Penampil gambar layar penuh (dipakai screenshot project, sertifikat, dan galeri World) --}}
    <dialog class="viewer" id="viewer" aria-label="Penampil gambar">
        <div class="viewer-stage">
            <img data-viewer-img alt="">
            <div class="viewer-bar">
                <p class="viewer-caption" data-viewer-caption></p>
                <p class="viewer-counter" data-viewer-counter></p>
            </div>
        </div>
        <button class="viewer-btn viewer-close" type="button" data-viewer-close aria-label="Tutup">&times;</button>
        <button class="viewer-btn viewer-prev" type="button" data-viewer-prev aria-label="Gambar sebelumnya">&lsaquo;</button>
        <button class="viewer-btn viewer-next" type="button" data-viewer-next aria-label="Gambar berikutnya">&rsaquo;</button>
    </dialog>

    <script src="{{ asset('js/site.js') }}" defer></script>
    <script src="{{ asset('js/viewer.js') }}" defer></script>
    <script src="{{ asset('js/background.js') }}" defer></script>
    <script src="{{ asset('js/cursor.js') }}" defer></script>
    <script src="{{ asset('js/reveal.js') }}" defer></script>
    @stack('scripts')
</body>
</html>