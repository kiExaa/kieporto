<section id="experience" class="section" aria-labelledby="experience-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Professional World</p>
            <h2 id="experience-title">Experience</h2>
        </div>

        <ol class="timeline">
            @foreach ($experiences as $experience)
                <li>
                    <span class="period">{{ $experience->start_date }} &ndash; {{ $experience->end_date ?: 'Sekarang' }}</span>
                    <h3>{{ $experience->title }}</h3>
                    <div class="sub">{{ collect([$experience->organization, $experience->location])->filter()->implode(' · ') }}</div>
                    @if ($experience->description)
                        <p class="desc">{{ $experience->description }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>