<section id="contact" class="section" aria-labelledby="contact-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Professional World</p>
            <h2 id="contact-title">Contact</h2>
        </div>

        <div class="card">
            <div class="contact-links">
                @forelse ($socialLinks as $link)
                    @php $external = ! str_starts_with($link->url, 'mailto:'); @endphp
                    <a class="btn btn-outline" href="{{ $link->url }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif>
                        {{ $link->platform }}
                        @if ($link->label)<small>{{ $link->label }}</small>@endif
                    </a>
                @empty
                    @if ($profile?->email)
                        <a class="btn btn-outline" href="mailto:{{ $profile->email }}">Email <small>{{ $profile->email }}</small></a>
                    @endif
                @endforelse
            </div>

            @if ($cv?->preview_enabled || $cv?->download_enabled || $resume?->preview_enabled)
                <div class="contact-docs">
                    <h3>Dokumen</h3>
                    <div class="contact-links">
                        @if ($cv?->preview_enabled)
                            <a class="btn btn-primary" href="{{ route('documents.show', 'cv') }}" target="_blank" rel="noopener">View CV</a>
                        @endif
                        @if ($cv?->download_enabled)
                            <a class="btn btn-outline" href="{{ route('documents.download', 'cv') }}">Download CV</a>
                        @endif
                        @if ($resume?->preview_enabled)
                            <a class="btn btn-outline" href="{{ route('documents.show', 'riwayat-hidup') }}" target="_blank" rel="noopener">Riwayat Hidup</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>