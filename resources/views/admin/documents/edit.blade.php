@extends('layouts.admin')

@section('title', 'Edit Dokumen')

@section('content')
    <h1>Edit Dokumen</h1>

    <form class="form" method="POST" action="{{ route('admin.documents.update', $document) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.documents._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.documents.index') }}">Batal</a>
        </div>
    </form>
@endsection