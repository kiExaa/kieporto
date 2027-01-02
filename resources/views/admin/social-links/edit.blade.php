@extends('layouts.admin')

@section('title', 'Edit Social Link')

@section('content')
    <h1>Edit Social Link</h1>

    <form class="form" method="POST" action="{{ route('admin.social-links.update', $socialLink) }}">
        @csrf
        @method('PUT')
        @include('admin.social-links._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.social-links.index') }}">Batal</a>
        </div>
    </form>
@endsection