@extends('layouts.admin')

@section('title', 'Tambah Dokumen')

@section('content')
    <h1>Tambah Dokumen</h1>

    <form class="form" method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.documents._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.documents.index') }}">Batal</a>
        </div>
    </form>
@endsection