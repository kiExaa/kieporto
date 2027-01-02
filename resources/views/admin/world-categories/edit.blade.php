@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <h1>Edit Kategori</h1>

    <form class="form" method="POST" action="{{ route('admin.world-categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.world-categories._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.world-categories.index') }}">Batal</a>
        </div>
    </form>
@endsection