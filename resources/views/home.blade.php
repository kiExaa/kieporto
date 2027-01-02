@extends('layouts.site')

@section('intro')
    <div class="intro" id="intro" role="dialog" aria-modal="true" aria-label="Pembuka">
        <button class="intro-skip" type="button" data-intro-skip>Skip</button>

        <div class="intro-content">
            <div class="intro-line" aria-hidden="true"></div>
            <p class="intro-eyebrow">Portfolio</p>
            <p class="intro-name">{{ $profile?->full_name ?? config('app.name') }}</p>
            @if ($profile?->professional_title)
                <p class="intro-role">{{ $profile->professional_title }}</p>
            @endif
            <button class="intro-enter" type="button" data-intro-enter>Enter My World</button>
        </div>
    </div>
@endsection

@section('content')
    @php $navIds = collect($nav)->pluck('id'); @endphp

    @include('site.sections.hero')
    @include('site.sections.quick-access')

    @if ($navIds->contains('about'))
        @include('site.sections.about')
    @endif

    @if ($navIds->contains('education'))
        @include('site.sections.education')
    @endif

    @if ($navIds->contains('experience'))
        @include('site.sections.experience')
    @endif

    @if ($navIds->contains('skills'))
        @include('site.sections.skills')
    @endif

    @if ($navIds->contains('projects'))
        @include('site.sections.projects')
    @endif

    @if ($navIds->contains('certificates'))
        @include('site.sections.certificates')
    @endif

    @if ($hasWorld)
        @include('site.sections.world')
    @endif

    @include('site.sections.contact')
@endsection

@push('head')
    <script>
        // Tentukan sebelum halaman tergambar, supaya tidak ada kedipan isi situs sebelum opening
        (function () {
            try {
                var root = document.documentElement;
                var forced = /[?&]intro=1(&|$)/.test(location.search);
                var seen = sessionStorage.getItem('intro-seen') === '1';
                var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

                if ((forced || (!seen && !location.hash)) && !reduce) {
                    root.classList.add('has-intro');
                    // Pengaman: kalau intro.js gagal dimuat, opening hilang sendiri
                    window.__introFailsafe = setTimeout(function () {
                        root.classList.remove('has-intro');
                    }, 8000);
                }
            } catch (e) {}
        })();
    </script>
@endpush

@push('scripts')
    <script src="{{ asset('js/intro.js') }}" defer></script>
@endpush