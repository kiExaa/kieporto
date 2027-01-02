@php
    $caption = collect([$certificate->title, $certificate->issuer, $certificate->issue_date])->filter()->implode(' · ');
@endphp

<figure class="cert-card">
    <a href="{{ $certificate->image_url }}"
       data-viewer="{{ $group }}"
       data-full="{{ $certificate->image_url }}"
       data-alt="Sertifikat {{ $certificate->title }}"
       data-caption="{{ $caption }}"
       aria-label="Lihat sertifikat {{ $certificate->title }}">
        <img src="{{ $certificate->thumb_url }}" alt="Sertifikat {{ $certificate->title }}" loading="lazy">
    </a>
    <figcaption>
        <span class="cert-title">{{ $certificate->title }}</span>
        @if ($certificate->issuer || $certificate->issue_date)
            <span class="cert-sub">{{ collect([$certificate->issuer, $certificate->issue_date])->filter()->implode(' · ') }}</span>
        @endif
    </figcaption>
</figure>