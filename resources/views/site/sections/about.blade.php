<section id="about" class="section" aria-labelledby="about-title">
    <div class="container about-grid {{ $profile->about_image_url ? '' : 'no-photo' }}">
        @if ($profile->about_image_url)
            <div class="about-photo">
                <img src="{{ $profile->about_image_url }}" alt="Foto {{ $profile->full_name }} di bagian About" width="800" height="1000" loading="lazy">
            </div>
        @endif

        <div>
            <p class="eyebrow">Professional World</p>
            <h2 id="about-title" style="margin: 6px 0 16px; font-size: clamp(1.6rem, 3.5vw, 2.3rem)">About Me</h2>

            @if ($profile->about)
                <div class="about-text">{{ $profile->about }}</div>
            @endif

            @if ($profile->location)
                <p class="about-meta">{{ $profile->location }}</p>
            @endif
        </div>
    </div>
</section>