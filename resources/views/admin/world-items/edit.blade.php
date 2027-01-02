@extends('layouts.admin')

@section('title', 'Edit Item')

@section('content')
    <h1>Edit Item</h1>

    <form class="form" method="POST" action="{{ route('admin.world-items.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.world-items._form')
        <div class="actions">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a class="btn btn-ghost" href="{{ route('admin.world-items.index', ['category' => $item->world_category_id]) }}">Kembali</a>
        </div>
    </form>

    <h2 class="section-title" id="gallery">Galeri foto</h2>

    <form class="form" method="POST" action="{{ route('admin.world-items.images.store', $item) }}" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label for="images">Tambah foto</label>
            <input id="images" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp">
            <div class="hint">Boleh pilih beberapa sekaligus (maksimal 10 per unggah). JPG, PNG, atau WebP, maksimal 16 MB per foto.</div>
            @error('images') <div class="error" role="alert">{{ $message }}</div> @enderror
            @foreach ($errors->get('images.*') as $messages)
                @foreach ($messages as $message)
                    <div class="error" role="alert">{{ $message }}</div>
                @endforeach
            @endforeach
        </div>
        <div class="actions">
            <button class="btn" type="submit">Unggah</button>
        </div>
    </form>

    <div style="margin-top: 24px">
        @if ($item->images->isEmpty())
            <div class="table-wrap"><div class="empty">Belum ada foto.</div></div>
        @else
            <div class="shots">
                @foreach ($item->images as $image)
                    <div class="shot">
                        <img src="{{ $image->thumb_url }}" alt="{{ $image->caption ?: $item->title }}" loading="lazy">

                        <form method="POST" action="{{ route('admin.world-items.images.update', [$item, $image]) }}">
                            @csrf
                            @method('PUT')
                            <div class="inline">
                                <input name="sort_order" type="number" min="0" value="{{ $image->sort_order }}" aria-label="Urutan">
                                <input name="caption" maxlength="255" value="{{ $image->caption }}" placeholder="Keterangan (opsional)" aria-label="Keterangan">
                            </div>
                            <button class="btn btn-ghost btn-sm" type="submit">Simpan</button>
                        </form>

                        <form method="POST" action="{{ route('admin.world-items.images.destroy', [$item, $image]) }}"
                              onsubmit="return confirm('Hapus foto ini? Tindakan tidak bisa dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection