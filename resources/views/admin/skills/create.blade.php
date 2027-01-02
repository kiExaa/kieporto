@extends('layouts.admin')

@section('title', 'Tambah Skill')

@section('content')
    <h1>Tambah Skill</h1>

    <form class="form" method="POST" action="{{ route('admin.skills.store') }}">
        @csrf
        @include('admin.skills._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.skills.index') }}">Batal</a>
        </div>
    </form>
@endsection