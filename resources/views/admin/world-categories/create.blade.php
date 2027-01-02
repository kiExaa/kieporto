@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <h1>Tambah Kategori</h1>

    <form class="form" method="POST" action="{{ route('admin.world-categories.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.world-categories._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.world-categories.index') }}">Batal</a>
        </div>
    </form>
@endsection