<div class="field">
    <label for="title">Judul *</label>
    <input id="title" name="title" value="{{ old('title', $certificate->title) }}" required>
    @error('title') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="issuer">Penerbit</label>
        <input id="issuer" name="issuer" value="{{ old('issuer', $certificate->issuer) }}">
        @error('issuer') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="issue_date">Tanggal terbit</label>
        <input id="issue_date" name="issue_date" maxlength="20" value="{{ old('issue_date', $certificate->issue_date) }}">
        <div class="hint">Tulis seperti di sertifikat, misalnya 13 Juli 2026.</div>
        @error('issue_date') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="certificate_number">Nomor sertifikat</label>
    <input id="certificate_number" name="certificate_number" value="{{ old('certificate_number', $certificate->certificate_number) }}">
    <div class="hint">Isi hanya kalau tertera di sertifikat.</div>
    @error('certificate_number') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="file">Gambar sertifikat {{ $certificate->exists ? '' : '*' }}</label>
    @if ($certificate->exists)
        <img class="thumb wide" src="{{ $certificate->thumb_url }}" alt="Sertifikat saat ini">
    @endif
    <input id="file" name="file" type="file" accept="image/jpeg,image/png,image/webp" {{ $certificate->exists ? '' : 'required' }}>
    <div class="hint">JPG, PNG, atau WebP, maksimal 8 MB. Pakai file terbesar dan paling tajam yang Anda punya. {{ $certificate->exists ? 'Kosongkan kalau tidak ingin mengganti.' : '' }}</div>
    @error('file') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $certificate->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $certificate->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $certificate->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

{{-- old() kosong = form baru dibuka; old() berisi = baru gagal validasi (kotak yang tidak dicentang tidak ikut terkirim) --}}
<div class="field">
    <label class="check">
        <input type="checkbox" name="featured" value="1" @checked(old() ? old('featured') : $certificate->featured)>
        Featured (tampil langsung di halaman utama)
    </label>
    <div class="hint">Yang tidak dicentang tetap bisa dilihat lewat "View All Certificates".</div>
</div>