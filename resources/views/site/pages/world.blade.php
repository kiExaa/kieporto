@extends('layouts.site')

@section('content')
    <div class="container page">
        <a class="crumb" href="{{ route('home') }}">&larr; Beranda</a>
        <p class="eyebrow">Personal World</p>
        <h1 class="page-title">Explore My World</h1>

        @if ($categories->isEmpty())
            <p class="empty-note">Belum ada konten yang ditampilkan.</p>
        @else
            <div class="world-select" data-world-select>
                <div class="world-tabs" data-tabs role="group" aria-label="Pilih kategori" hidden></div>

                @foreach ($categories as $category)
                    @php $image = $category->cardImageUrl(); @endphp
                    <article class="world-panel" id="cat-{{ $category->slug }}" data-panel data-title="{{ $category->name }}">
                        @if ($image)
                            <img src="{{ $image }}" alt="Foto {{ $category->name }}" loading="lazy">
                        @else
                            <div class="placeholder" aria-hidden="true"></div>
                        @endif

                        <div class="world-panel-body">
                            <h2>{{ $category->name }}</h2>
                            @if ($category->description)
                                <p>{{ $category->description }}</p>
                            @endif
                            <a class="btn btn-primary" href="{{ $category->exploreUrl() }}">Explore</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <script src="{{ asset('js/world.js') }}" defer></script>
@endsection