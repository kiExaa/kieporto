@php
    $tech = $project->technologyList();
    $meta = collect([$project->type, $project->year])->filter()->implode(' · ');
@endphp

<article class="project-card {{ ! empty($featured) ? 'is-featured' : '' }}">
    @if ($project->cover_thumb_url)
        <img class="project-cover" src="{{ ! empty($featured) ? $project->cover_url : $project->cover_thumb_url }}" alt="" loading="lazy">
    @else
        <div class="project-cover placeholder" aria-hidden="true"></div>
    @endif

    <div class="project-body">
        @if ($meta)
            <p class="project-meta">{{ $meta }}</p>
        @endif

        <h3><a class="card-link" href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>

        @if ($project->short_description)
            <p class="project-desc">{{ $project->short_description }}</p>
        @endif

        @if ($tech)
            <ul class="chips">
                @foreach (array_slice($tech, 0, 4) as $name)
                    <li class="chip">{{ $name }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</article>