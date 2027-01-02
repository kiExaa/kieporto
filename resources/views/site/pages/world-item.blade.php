@extends('layouts.site')

@section('content')
    @php
        // Hometown punya gaya bercerita ("Where I Come From"), bukan gaya wisata
        $story = $category->slug === 'hometown';
    @endphp

    <article class="container page {{ $story ? 'story' : '' }}">
        <a class="crumb" href="{{ route('world.category', $category->slug) }}">&larr; {{ $category->name }}</a>

        <p class="eyebrow">{{ $story ? 'Where I Come From' : $category->name }}</p>
        <h1 class="page-title">{{ $item->title }}</h1>

        @if ($story && $item->preview_url)
            <img class="detail-cover" src="{{ $item->preview_url }}" alt="{{ $item->title }}" fetchpriority="high">
        @endif

        @if ($item->description)
            <section class="detail-block">
                <div class="prose">{{ $item->description }}</div>
            </section>
        @endif

        @if ($item->images->isNotEmpty())
            <section class="detail-block wide">
                <div class="gallery">
                    @foreach ($item->images as $image)
                        @php $alt = $image->caption ?: $item->title; @endphp
                        <figure>
                            <a href="{{ $image->url }}"
                               data-viewer="world-{{ $item->id }}"
                               data-full="{{ $image->url }}"
                               data-alt="{{ $alt }}"
                               data-caption="{{ $image->caption }}"
                               aria-label="Perbesar: {{ $alt }}">
                                <img src="{{ $image->thumb_url }}" alt="{{ $alt }}" loading="lazy">
                            </a>
                            @if ($image->caption)
                                <figcaption>{{ $image->caption }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </section>
        @elseif (! $item->description)
            <p class="empty-note">Isi item ini belum ditambahkan.</p>
        @endif
    </article>
@endsection