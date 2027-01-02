<div class="form-row">
    <div class="field">
        <label for="category">Kategori *</label>
        <input id="category" name="category" list="category-list" value="{{ old('category', $skill->category) }}" required>
        <datalist id="category-list">
            <option value="Hardware & Software">
            <option value="Web Development">
            <option value="Database">
            <option value="UI/UX">
            <option value="Networking & IT Support">
            <option value="Professional Skills">
        </datalist>
        <div class="hint">Pilih dari saran, supaya penulisan kategori seragam.</div>
        @error('category') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="name">Nama skill *</label>
        <input id="name" name="name" value="{{ old('name', $skill->name) }}" required>
        <div class="hint">Boleh beberapa skill sekaligus, pisahkan dengan koma.</div>
        @error('name') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="description">Deskripsi (opsional)</label>
    <textarea id="description" name="description">{{ old('description', $skill->description) }}</textarea>
    @error('description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $skill->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $skill->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $skill->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>