<div class="field">
    <label for="institution">Institusi *</label>
    <input id="institution" name="institution" value="{{ old('institution', $education->institution) }}" required>
    @error('institution') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="major">Jurusan</label>
        <input id="major" name="major" value="{{ old('major', $education->major) }}">
        @error('major') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="degree">Gelar / Jenjang</label>
        <input id="degree" name="degree" value="{{ old('degree', $education->degree) }}">
        @error('degree') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-row">
    <div class="field">
        <label for="start_year">Tahun masuk *</label>
        <input id="start_year" name="start_year" inputmode="numeric" maxlength="4" value="{{ old('start_year', $education->start_year) }}" required>
        @error('start_year') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="end_year">Tahun lulus</label>
        <input id="end_year" name="end_year" inputmode="numeric" maxlength="4" value="{{ old('end_year', $education->end_year) }}">
        <div class="hint">Kosongkan kalau masih berjalan (tampil "Sekarang").</div>
        @error('end_year') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description">{{ old('description', $education->description) }}</textarea>
    @error('description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $education->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $education->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $education->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>