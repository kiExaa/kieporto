<div class="form-row">
    <div class="field">
        <label for="title">Judul *</label>
        <input id="title" name="title" value="{{ old('title', $project->title) }}" required>
        @error('title') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="type">Jenis</label>
        <input id="type" name="type" list="type-list" value="{{ old('type', $project->type) }}">
        <datalist id="type-list">
            <option value="Web App">
            <option value="Website">
            <option value="UI/UX Design">
        </datalist>
        <div class="hint">Pilih dari saran atau tulis sendiri.</div>
        @error('type') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-row">
    <div class="field">
        <label for="slug">Slug (alamat halaman)</label>
        <input id="slug" name="slug" value="{{ old('slug', $project->slug) }}">
        <div class="hint">Huruf kecil dan tanda hubung, misalnya toko-badminton. Kosongkan agar dibuat otomatis dari judul.</div>
        @error('slug') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="year">Tahun</label>
        <input id="year" name="year" inputmode="numeric" maxlength="4" value="{{ old('year', $project->year) }}">
        <div class="hint">Isi hanya kalau Anda yakin tahunnya.</div>
        @error('year') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="short_description">Deskripsi singkat</label>
    <input id="short_description" name="short_description" maxlength="255" value="{{ old('short_description', $project->short_description) }}">
    <div class="hint">Satu kalimat untuk kartu project. Maksimal 255 karakter.</div>
    @error('short_description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="description">Overview</label>
    <textarea id="description" name="description" style="min-height: 160px">{{ old('description', $project->description) }}</textarea>
    @error('description') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="problem">Problem</label>
        <textarea id="problem" name="problem">{{ old('problem', $project->problem) }}</textarea>
        @error('problem') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="solution">Solution</label>
        <textarea id="solution" name="solution">{{ old('solution', $project->solution) }}</textarea>
        @error('solution') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="features">Features</label>
    <textarea id="features" name="features">{{ old('features', $project->features) }}</textarea>
    <div class="hint">Satu fitur per baris (tekan Enter untuk baris baru).</div>
    @error('features') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="technologies">Technology</label>
    <input id="technologies" name="technologies" value="{{ old('technologies', $project->technologies) }}">
    <div class="hint">Pisahkan dengan koma, misalnya: PHP Native, MySQL, Bootstrap. Tulis hanya yang benar-benar dipakai.</div>
    @error('technologies') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="role">My Role</label>
        <input id="role" name="role" value="{{ old('role', $project->role) }}">
        @error('role') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="result">Result</label>
        <textarea id="result" name="result">{{ old('result', $project->result) }}</textarea>
        @error('result') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-row">
    <div class="field">
        <label for="project_url">Link project</label>
        <input id="project_url" name="project_url" value="{{ old('project_url', $project->project_url) }}">
        <div class="hint">Opsional. Harus diawali https://</div>
        @error('project_url') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="github_url">Link GitHub</label>
        <input id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}">
        <div class="hint">Opsional. Harus diawali https://</div>
        @error('github_url') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="cover_image">Foto sampul</label>
    @if ($project->cover_thumb_url)
        <img class="thumb" src="{{ $project->cover_thumb_url }}" alt="Sampul saat ini">
    @endif
    <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp">
    <div class="hint">Tampil di kartu project. JPG, PNG, atau WebP, maksimal 8 MB. Kosongkan kalau tidak ingin mengganti.</div>
    @error('cover_image') <div class="error" role="alert">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order) }}">
        <div class="hint">Angka kecil tampil lebih dulu.</div>
        @error('sort_order') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status *</label>
        <select id="status" name="status">
            <option value="published" @selected(old('status', $project->status) === 'published')>Published (tampil)</option>
            <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft (disembunyikan)</option>
        </select>
        <div class="hint">Pakai Draft kalau datanya belum lengkap atau belum Anda pastikan.</div>
        @error('status') <div class="error" role="alert">{{ $message }}</div> @enderror
    </div>
</div>

{{-- old() kosong = form baru dibuka; old() berisi = baru gagal validasi (kotak yang tidak dicentang tidak ikut terkirim) --}}
<div class="field">
    <label class="check">
        <input type="checkbox" name="featured" value="1" @checked(old() ? old('featured') : $project->featured)>
        Featured (ditampilkan sebagai project utama di Home)
    </label>
</div>