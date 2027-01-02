@php
    $tiles = [];

    if ($cv?->preview_enabled) {
        $tiles[] = ['label' => 'CV', 'href' => route('documents.show', 'cv'), 'external' => true];
    }

    foreach (['projects' => 'Projects', 'experience' => 'Experience', 'skills' => 'Skills', 'contact' => 'Contact'] as $id => $label) {
        if ($navIds->contains($id)) {
            $tiles[] = ['label' => $label, 'href' => '#' . $id, 'external' => false];
        }
    }
@endphp

@if (count($tiles))
    <section class="quick" aria-label="Akses cepat">
        <div class="container">
            <ul class="quick-grid">
                @foreach ($tiles as $tile)
                    <li>
                        <a class="quick-tile" href="{{ $tile['href'] }}" @if ($tile['external']) target="_blank" rel="noopener" @endif>
                            <span>{{ $tile['label'] }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif