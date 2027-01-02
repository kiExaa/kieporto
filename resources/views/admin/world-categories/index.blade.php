@extends('layouts.admin')

@section('title', 'World Categories')

@section('content')
    <div class="page-head">
        <h1>World Categories</h1>
        <a class="btn" href="{{ route('admin.world-categories.create') }}">+ Tambah</a>
    </div>

    <div class="table-wrap">
        @if ($categories->isEmpty())
            <div class="empty">Belum ada kategori.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Kategori</th><th>Item</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <div class="cell-flex">
                                    @if ($category->cover_thumb_url)
                                        <img class="thumb-sm" src="{{ $category->cover_thumb_url }}" alt="Sampul {{ $category->name }}" loading="lazy">
                                    @endif
                                    <div>
                                        <strong>{{ $category->name }}</strong><br>
                                        <span class="muted">{{ $category->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $category->items_count }}</td>
                            <td><span class="badge badge-{{ $category->status }}">{{ $category->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.world-items.index', ['category' => $category->id]) }}">Item</a>
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.world-categories.edit', $category) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.world-categories.destroy', $category) }}"
                                          onsubmit="return confirm('Hapus kategori ini beserta SEMUA item dan fotonya? Tindakan tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection