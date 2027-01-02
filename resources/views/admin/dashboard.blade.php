@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Halo, {{ auth()->user()->name }}</h1>

    <div class="grid">
        @foreach ($stats as $stat)
            @if (Route::has($stat['route']))
                <a class="card" href="{{ route($stat['route']) }}">
                    <div class="count">{{ $stat['count'] }}</div>
                    <div class="label">{{ $stat['label'] }}</div>
                </a>
            @else
                <div class="card disabled" aria-disabled="true">
                    <div class="count">{{ $stat['count'] }}</div>
                    <div class="label">{{ $stat['label'] }} (segera)</div>
                </div>
            @endif
        @endforeach
    </div>
@endsection