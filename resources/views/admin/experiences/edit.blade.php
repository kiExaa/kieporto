@extends('layouts.admin')

@section('title', 'Edit Pengalaman')

@section('content')
    <h1>Edit Pengalaman</h1>

    <form class="form" method="POST" action="{{ route('admin.experiences.update', $experience) }}">
        @csrf
        @method('PUT')
        @include('admin.experiences._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.experiences.index') }}">Batal</a>
        </div>
    </form>
@endsection