<section class="hero" aria-labelledby="hero-title">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Portfolio</p>
            <h1 id="hero-title">{{ $profile?->full_name ?? config('app.name') }}</h1>

            @if ($profile?->professional_title)
                <p class="title">{{ $profile->professional_title }}</p>
            @endif

            @if ($profile?->short_bio)
                <p class="bio">{{ $profile->short_bio }}</p>
            @endif

            <div class="cta">
                @if ($hasWorld ?? false)
                    <a class="btn btn-primary" href="{{ route('world.index') }}">Explore My World</a>
                @endif
                @if ($navIds->contains('projects'))
                    <a class="btn btn-outline" href="#projects">View Projects</a>
                @endif
                @if ($cv?->preview_enabled)
                    <a class="btn btn-outline" href="{{ route('documents.show', 'cv') }}" target="_blank" rel="noopener">View CV</a>
                @endif
            </div>
        </div>

        @if ($profile?->profile_image_url)
            <div class="hero-photo">
                {{-- Foto menghadap ke kiri (ke arah teks), tidak di-mirror --}}
                <img src="{{ $profile->profile_image_url }}" alt="Foto {{ $profile->full_name }}" width="840" height="1050" fetchpriority="high">
            </div>
        @endif
    </div>
</section>