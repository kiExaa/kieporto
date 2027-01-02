@extends('layouts.site')

@section('content')
    <div class="container page">
        <a class="crumb" href="{{ route('home') }}">&larr; Beranda</a>
        <p class="eyebrow">Professional World</p>
        <h1 class="page-title" style="margin-bottom: 28px">All Certificates</h1>

        @if ($certificates->isEmpty())
            <p class="empty-note">Belum ada sertifikat yang ditampilkan.</p>
        @else
            <div class="cert-grid">
                @foreach ($certificates as $certificate)
                    @include('site.partials.certificate-card', ['certificate' => $certificate, 'group' => 'all-certificates'])
                @endforeach
            </div>
        @endif
    </div>
@endsection