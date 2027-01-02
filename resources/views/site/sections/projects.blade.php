<section id="projects" class="section" aria-labelledby="projects-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Professional World</p>
            <h2 id="projects-title">Featured Projects</h2>
        </div>

        <div class="featured-grid">
            @foreach ($featuredProjects as $project)
                @include('site.partials.project-card', ['project' => $project, 'featured' => true])
            @endforeach
        </div>

        @if ($projectCount > $featuredProjects->count())
            <p class="more"><a class="btn btn-outline" href="{{ route('projects.index') }}">View All Projects</a></p>
        @endif
    </div>
</section>