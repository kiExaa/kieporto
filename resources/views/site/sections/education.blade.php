<section id="education" class="section" aria-labelledby="education-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Professional World</p>
            <h2 id="education-title">Education</h2>
        </div>

        <ol class="timeline">
            @foreach ($educations as $education)
                <li>
                    <span class="period">{{ $education->start_year }} &ndash; {{ $education->end_year ?: 'Sekarang' }}</span>
                    <h3>{{ $education->institution }}</h3>
                    @if ($education->major || $education->degree)
                        <div class="sub">{{ collect([$education->major, $education->degree])->filter()->implode(' · ') }}</div>
                    @endif
                    @if ($education->description)
                        <p class="desc">{{ $education->description }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>