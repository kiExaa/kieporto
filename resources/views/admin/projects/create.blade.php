@extends('layouts.admin')

@section('title', 'Tambah Project')

@section('content')
    <h1>Tambah Project</h1>

    <form class="form" method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.projects._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.projects.index') }}">Batal</a>
        </div>
    </form>
@endsection