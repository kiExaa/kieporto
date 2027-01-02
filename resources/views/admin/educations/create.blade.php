@extends('layouts.admin')

@section('title', 'Tambah Pendidikan')

@section('content')
    <h1>Tambah Pendidikan</h1>

    <form class="form" method="POST" action="{{ route('admin.educations.store') }}">
        @csrf
        @include('admin.educations._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.educations.index') }}">Batal</a>
        </div>
    </form>
@endsection