<article class="project-card">
    @if ($item->preview_thumb_url)
        <img class="project-cover" src="{{ $item->preview_thumb_url }}" alt="" loading="lazy">
    @else
        <div class="project-cover placeholder" aria-hidden="true"></div>
    @endif

    <div class="project-body">
        <h3><a class="card-link" href="{{ route('world.item', [$category->slug, $item->id]) }}">{{ $item->title }}</a></h3>

        @if ($item->description)
            <p class="project-desc">{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 140) }}</p>
        @endif

        <span class="explore-label">Explore &rarr;</span>
    </div>
</article>