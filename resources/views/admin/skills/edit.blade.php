@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')
    <h1>Edit Skill</h1>

    <form class="form" method="POST" action="{{ route('admin.skills.update', $skill) }}">
        @csrf
        @method('PUT')
        @include('admin.skills._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.skills.index') }}">Batal</a>
        </div>
    </form>
@endsection