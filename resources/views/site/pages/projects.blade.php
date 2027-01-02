@extends('layouts.site')

@section('content')
    <div class="container page">
        <a class="crumb" href="{{ route('home') }}">&larr; Beranda</a>
        <p class="eyebrow">Professional World</p>
        <h1 class="page-title">All Projects</h1>

        @if ($projects->isEmpty())
            <p class="empty-note">Belum ada project yang ditampilkan.</p>
        @else
            <div class="project-grid">
                @foreach ($projects as $project)
                    @include('site.partials.project-card', ['project' => $project, 'featured' => false])
                @endforeach
            </div>
        @endif
    </div>
@endsection