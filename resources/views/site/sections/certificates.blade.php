<section id="certificates" class="section" aria-labelledby="certificates-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Professional World</p>
            <h2 id="certificates-title">Certificates</h2>
        </div>

        <div class="cert-grid">
            @foreach ($certificates as $certificate)
                @include('site.partials.certificate-card', ['certificate' => $certificate, 'group' => 'home-certificates'])
            @endforeach
        </div>

        @if ($certificateCount > $certificates->count())
            <p class="more"><a class="btn btn-outline" href="{{ route('certificates.index') }}">View All Certificates</a></p>
        @endif
    </div>
</section>