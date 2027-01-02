<div class="form-row">
    <div class="field">
        <label for="world_category_id">Kategori *</label>
        <select id="world_category_id" name="world_category_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('world_category_id', $item->world_category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('world_category_id') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="title">Judul *</label>
        <input id="title" name="title" value="{{ old('title', $item->title) }}" required>
        @error('title') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="description">Deskripsi / cerita</label>
    <textarea id="description" name="description" style="min-height: 200px">{{ old('description', $item->description) }}</textarea>
    <div class="hint">Tulis dengan kata-kata Anda sendiri. Untuk Hometown, ini tempat cerita "Where I Come From". Boleh dikosongkan dulu.</div>
    @error('description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="preview_image">Foto preview</label>
    @if ($item->preview_thumb_url)
        <img class="thumb" src="{{ $item->preview_thumb_url }}" alt="Preview saat ini">
    @endif
    <input id="preview_image" name="preview_image" type="file" accept="image/jpeg,image/png,image/webp">
    <div class="hint">Satu foto yang tampil sebelum pengunjung menekan EXPLORE. JPG, PNG, atau WebP, maksimal 16 MB. Kosongkan kalau tidak ingin mengganti.</div>
    @error('preview_image') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $item->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu di dalam kategorinya.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $item->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $item->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>