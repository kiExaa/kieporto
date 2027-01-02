@php
    // Halaman error tidak menerima data dari controller, jadi data situs diambil di sini.
    // Kalau database bermasalah, halaman 404 tetap tampil dalam bentuk sederhana.
    $site = ['profile' => null, 'socialLinks' => collect(), 'cv' => null, 'resume' => null, 'nav' => [], 'hasWorld' => false];
    try {
        $site = array_merge($site, \App\Support\SiteData::common());
    } catch (\Throwable $e) {
        //
    }
    extract($site);

    $metaTitle = 'Halaman tidak ditemukan | ' . ($profile?->full_name ?? config('app.name'));
    $metaDescription = 'Halaman yang Anda cari tidak ditemukan.';
@endphp

@extends('layouts.site')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <section class="notfound" aria-labelledby="notfound-title">
        <div class="container">
            <p class="notfound-code" aria-hidden="true">404</p>

            {{-- DRAFT: teks di bawah ini menunggu persetujuan Anda --}}
            <h1 class="page-title" id="notfound-title">Anda tersesat di luar peta</h1>
            <p class="lead">Halaman yang Anda cari tidak ada di dunia ini. Mungkin alamatnya salah ketik, atau halamannya sudah dipindahkan.</p>

            <div class="cta">
                <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
                @if ($hasWorld)
                    <a class="btn btn-outline" href="{{ route('world.index') }}">Explore My World</a>
                @endif
            </div>

            @if (count($nav))
                <p class="hint-label">Atau langsung ke:</p>
                <ul class="chips">
                    @foreach ($nav as $item)
                        <li><a class="chip chip-link" href="{{ route('home') }}#{{ $item['id'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection