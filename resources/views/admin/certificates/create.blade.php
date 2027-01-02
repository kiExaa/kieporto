@extends('layouts.admin')

@section('title', 'Tambah Sertifikat')

@section('content')
    <h1>Tambah Sertifikat</h1>

    <form class="form" method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.certificates._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.certificates.index') }}">Batal</a>
        </div>
    </form>
@endsection