@extends('layouts.site')

@section('content')
    @php $navIds = collect($nav)->pluck('id'); @endphp

    @include('site.sections.hero')
    @include('site.sections.quick-access')

    @if ($navIds->contains('about'))
        @include('site.sections.about')
    @endif

    @if ($navIds->contains('education'))
        @include('site.sections.education')
    @endif

    @if ($navIds->contains('experience'))
        @include('site.sections.experience')
    @endif

    @if ($navIds->contains('skills'))
        @include('site.sections.skills')
    @endif

    @if ($navIds->contains('projects'))
        @include('site.sections.projects')
    @endif

    @if ($navIds->contains('certificates'))
        @include('site.sections.certificates')
    @endif

    @if ($hasWorld)
        @include('site.sections.world')
    @endif

    @include('site.sections.contact')
@endsection