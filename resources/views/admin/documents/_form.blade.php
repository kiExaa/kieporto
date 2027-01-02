<div class="form-row">
    <div class="field">
        <label for="type">Jenis *</label>
        <select id="type" name="type" required>
            <option value="">Pilih jenis</option>
            @foreach (\App\Models\Document::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $document->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="title">Judul *</label>
        <input id="title" name="title" value="{{ old('title', $document->title) }}" required>
        <div class="hint">Dipakai juga sebagai nama file saat diunduh, misalnya "CV Khairul Rizki".</div>
        @error('title') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="file">File PDF {{ $document->exists ? '' : '*' }}</label>
    @if ($document->exists)
        <div class="hint" style="margin: 0 0 8px">File saat ini sudah tersimpan. Pilih file baru hanya kalau ingin menggantinya.</div>
    @endif
    <input id="file" name="file" type="file" accept="application/pdf" {{ $document->exists ? '' : 'required' }}>
    <div class="hint">Hanya PDF, maksimal 10 MB.</div>
    @error('file') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

{{-- old() kosong = form baru dibuka; old() berisi = baru gagal validasi (kotak yang tidak dicentang tidak ikut terkirim) --}}
<div class="field">
    <div class="checks">
        <label class="check">
            <input type="checkbox" name="preview_enabled" value="1" @checked(old() ? old('preview_enabled') : $document->preview_enabled)>
            Boleh dilihat di browser (view)
        </label>
        <label class="check">
            <input type="checkbox" name="download_enabled" value="1" @checked(old() ? old('download_enabled') : $document->download_enabled)>
            Boleh diunduh (download)
        </label>
    </div>
    <div class="hint">CV: centang keduanya. Riwayat Hidup: centang view saja, download dikosongkan.</div>
</div>

<div class="field">
    <label for="status">Status *</label>
    <select id="status" name="status">
        <option value="published" @selected(old('status', $document->status) === 'published')>Published (tampil)</option>
        <option value="draft" @selected(old('status', $document->status) === 'draft')>Draft (disembunyikan)</option>
    </select>
    @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>