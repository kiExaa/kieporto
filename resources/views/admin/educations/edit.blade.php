@extends('layouts.admin')

@section('title', 'Edit Pendidikan')

@section('content')
    <h1>Edit Pendidikan</h1>

    <form class="form" method="POST" action="{{ route('admin.educations.update', $education) }}">
        @csrf
        @method('PUT')
        @include('admin.educations._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.educations.index') }}">Batal</a>
        </div>
    </form>
@endsection