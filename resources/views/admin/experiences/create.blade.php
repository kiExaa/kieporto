@extends('layouts.admin')

@section('title', 'Tambah Pengalaman')

@section('content')
    <h1>Tambah Pengalaman</h1>

    <form class="form" method="POST" action="{{ route('admin.experiences.store') }}">
        @csrf
        @include('admin.experiences._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.experiences.index') }}">Batal</a>
        </div>
    </form>
@endsection