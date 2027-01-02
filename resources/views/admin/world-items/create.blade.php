@extends('layouts.admin')

@section('title', 'Tambah Item')

@section('content')
    <h1>Tambah Item</h1>

    <form class="form" method="POST" action="{{ route('admin.world-items.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.world-items._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn btn-ghost" href="{{ route('admin.world-items.index') }}">Batal</a>
        </div>
    </form>
@endsection