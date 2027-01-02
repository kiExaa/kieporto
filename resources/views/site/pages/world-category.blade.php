@extends('layouts.site')

@section('content')
    <div class="container page">
        <a class="crumb" href="{{ route('world.index') }}#cat-{{ $category->slug }}">&larr; My World</a>
        <p class="eyebrow">Personal World</p>
        <h1 class="page-title">{{ $category->name }}</h1>

        @if ($category->description)
            <p class="lead">{{ $category->description }}</p>
        @endif

        <div class="project-grid">
            @foreach ($category->items as $item)
                @include('site.partials.world-card', ['category' => $category, 'item' => $item])
            @endforeach
        </div>
    </div>
@endsection