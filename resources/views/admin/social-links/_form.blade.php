<div class="form-row">
    <div class="field">
        <label for="platform">Platform *</label>
        <input id="platform" name="platform" list="platform-list" value="{{ old('platform', $socialLink->platform) }}" required>
        <datalist id="platform-list">
            <option value="Email">
            <option value="GitHub">
            <option value="Instagram">
            <option value="TikTok">
        </datalist>
        @error('platform') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="label">Label tampilan</label>
        <input id="label" name="label" value="{{ old('label', $socialLink->label) }}">
        <div class="hint">Opsional, misalnya @kiki_exaa.</div>
        @error('label') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="url">URL *</label>
    <input id="url" name="url" value="{{ old('url', $socialLink->url) }}" required>
    <div class="hint">Awali dengan https://. Untuk email, tulis mailto:alamat@email.com</div>
    @error('url') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="icon">Ikon</label>
    <input id="icon" name="icon" value="{{ old('icon', $socialLink->icon) }}">
    <div class="hint">Opsional. Dipakai di tahap tampilan publik; boleh dikosongkan dulu.</div>
    @error('icon') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $socialLink->sort_order) }}">
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $socialLink->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $socialLink->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>