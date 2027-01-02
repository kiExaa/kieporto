<div class="form-row">
    <div class="field">
        <label for="name">Nama *</label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" required>
        @error('name') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="slug">Slug (alamat halaman)</label>
        <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}">
        <div class="hint">Huruf kecil dan tanda hubung, misalnya hometown. Kosongkan agar dibuat otomatis dari nama.</div>
        @error('slug') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="description">Deskripsi singkat</label>
    <textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
    <div class="hint">Tampil di kartu kategori, di bawah judul.</div>
    @error('description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="cover_image">Foto sampul</label>
    @if ($category->cover_thumb_url)
        <img class="thumb" src="{{ $category->cover_thumb_url }}" alt="Sampul saat ini">
    @endif
    <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp">
    <div class="hint">Satu foto preview untuk kartu kategori. JPG, PNG, atau WebP, maksimal 16 MB. Kosongkan kalau tidak ingin mengganti.</div>
    @error('cover_image') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $category->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $category->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>