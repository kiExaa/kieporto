<div class="form-row">
    <div class="field">
        <label for="title">Posisi *</label>
        <input id="title" name="title" value="{{ old('title', $experience->title) }}" required>
        @error('title') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="organization">Organisasi / Perusahaan *</label>
        <input id="organization" name="organization" value="{{ old('organization', $experience->organization) }}" required>
        @error('organization') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="location">Lokasi</label>
    <input id="location" name="location" value="{{ old('location', $experience->location) }}">
    @error('location') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="start_date">Mulai *</label>
        <input id="start_date" name="start_date" value="{{ old('start_date', $experience->start_date) }}" required>
        <div class="hint">Tulis seperti yang ingin tampil, misalnya 2025.</div>
        @error('start_date') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="end_date">Selesai</label>
        <input id="end_date" name="end_date" value="{{ old('end_date', $experience->end_date) }}">
        <div class="hint">Kosongkan kalau masih berjalan (tampil "Sekarang").</div>
        @error('end_date') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description', $experience->description) }}</textarea>
    @error('description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $experience->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $experience->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $experience->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>