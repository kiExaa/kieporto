@extends('layouts.admin')

@section('title', 'Edit Sertifikat')

@section('content')
    <h1>Edit Sertifikat</h1>

    <form class="form" method="POST" action="{{ route('admin.certificates.update', $certificate) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.certificates._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.certificates.index') }}">Batal</a>
        </div>
    </form>
@endsection