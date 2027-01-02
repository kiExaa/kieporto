@extends('layouts.site')

@section('content')
    @php
        $techs = $project->technologyList();
        $features = $project->featureList();
        $meta = collect([$project->type, $project->year])->filter()->implode(' · ');
    @endphp

    <article class="container page">
        <a class="crumb" href="{{ route('projects.index') }}">&larr; Semua project</a>

        <p class="eyebrow">{{ $meta ?: 'Project' }}</p>
        <h1 class="page-title">{{ $project->title }}</h1>

        @if ($project->short_description)
            <p class="lead">{{ $project->short_description }}</p>
        @endif

        @if ($project->project_url || $project->github_url)
            <div class="link-row">
                @if ($project->project_url)
                    <a class="btn btn-primary" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">Buka project</a>
                @endif
                @if ($project->github_url)
                    <a class="btn btn-outline" href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer">Lihat di GitHub</a>
                @endif
            </div>
        @endif

        @if ($project->cover_url)
            <img class="detail-cover" src="{{ $project->cover_url }}" alt="Tampilan utama {{ $project->title }}" fetchpriority="high">
        @endif

        @if ($project->description)
            <section class="detail-block"><h2>Overview</h2><div class="prose">{{ $project->description }}</div></section>
        @endif

        @if ($project->problem)
            <section class="detail-block"><h2>Problem</h2><div class="prose">{{ $project->problem }}</div></section>
        @endif

        @if ($project->solution)
            <section class="detail-block"><h2>Solution</h2><div class="prose">{{ $project->solution }}</div></section>
        @endif

        @if ($features)
            <section class="detail-block">
                <h2>Features</h2>
                <ul class="feature-list">
                    @foreach ($features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($techs)
            <section class="detail-block">
                <h2>Technology</h2>
                <ul class="chips">
                    @foreach ($techs as $tech)
                        <li class="chip">{{ $tech }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($project->role)
            <section class="detail-block"><h2>My Role</h2><div class="prose">{{ $project->role }}</div></section>
        @endif

        @if ($project->images->isNotEmpty())
            <section class="detail-block wide">
                <h2>Screenshots</h2>
                <div class="gallery">
                    @foreach ($project->images as $image)
                        @php $alt = $image->caption ?: 'Screenshot ' . $project->title; @endphp
                        <figure>
                            <a href="{{ $image->url }}"
                               data-viewer="project-{{ $project->id }}"
                               data-full="{{ $image->url }}"
                               data-alt="{{ $alt }}"
                               data-caption="{{ $image->caption }}"
                               aria-label="Perbesar: {{ $alt }}">
                                <img src="{{ $image->thumb_url }}" alt="{{ $alt }}" loading="lazy">
                            </a>
                            @if ($image->caption)
                                <figcaption>{{ $image->caption }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($project->result)
            <section class="detail-block"><h2>Result</h2><div class="prose">{{ $project->result }}</div></section>
        @endif
    </article>
@endsection