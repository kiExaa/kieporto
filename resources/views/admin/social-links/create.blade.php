@extends('layouts.admin')

@section('title', 'Tambah Social Link')

@section('content')
    <h1>Tambah Social Link</h1>

    <form class="form" method="POST" action="{{ route('admin.social-links.store') }}">
        @csrf
        @include('admin.social-links._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.social-links.index') }}">Batal</a>
        </div>
    </form>
@endsection