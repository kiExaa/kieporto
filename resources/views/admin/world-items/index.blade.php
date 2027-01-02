@extends('layouts.admin')

@section('title', 'World Items')

@section('content')
    <div class="page-head">
        <h1>World Items</h1>
        <a class="btn" href="{{ route('admin.world-items.create', request('category') ? ['category' => request('category')] : []) }}">+ Tambah</a>
    </div>

    <form class="filter" method="GET" action="{{ route('admin.world-items.index') }}">
        <label for="category" class="muted">Kategori</label>
        <select id="category" name="category" onchange="this.form.submit()">
            <option value="">Semua</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) request('category') === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-ghost btn-sm" type="submit">Tampilkan</button>
    </form>

    <div class="table-wrap">
        @if ($items->isEmpty())
            <div class="empty">Belum ada item.</div>
        @else
            <table>
                <thead>
                    <tr><th>Urutan</th><th>Item</th><th>Kategori</th><th>Foto</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->sort_order }}</td>
                            <td>
                                <div class="cell-flex">
                                    @if ($item->preview_thumb_url)
                                        <img class="thumb-sm" src="{{ $item->preview_thumb_url }}" alt="Preview {{ $item->title }}" loading="lazy">
                                    @endif
                                    <strong>{{ $item->title }}</strong>
                                </div>
                            </td>
                            <td>{{ $item->category?->name }}</td>
                            <td>{{ $item->images_count }}</td>
                            <td><span class="badge badge-{{ $item->status }}">{{ $item->status }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.world-items.edit', $item) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.world-items.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus item ini beserta semua fotonya? Tindakan tidak bisa dibatalkan.')">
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