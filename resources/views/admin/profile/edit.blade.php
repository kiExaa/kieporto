@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
    <h1>Profile</h1>

    <form class="form" method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="field">
                <label for="full_name">Nama lengkap *</label>
                <input id="full_name" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required>
                @error('full_name') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="professional_title">Professional title *</label>
                <input id="professional_title" name="professional_title" value="{{ old('professional_title', $profile->professional_title) }}" required>
                @error('professional_title') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="field">
                <label for="email">Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" required>
                @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="location">Lokasi</label>
                <input id="location" name="location" value="{{ old('location', $profile->location) }}">
                @error('location') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="field">
            <label for="short_bio">Bio singkat</label>
            <textarea id="short_bio" name="short_bio">{{ old('short_bio', $profile->short_bio) }}</textarea>
            <div class="hint">Satu atau dua kalimat untuk Hero. Maksimal 500 karakter.</div>
            @error('short_bio') <div class="error" role="alert">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="about">Tentang saya</label>
            <textarea id="about" name="about" style="min-height: 220px">{{ old('about', $profile->about) }}</textarea>
            <div class="hint">Cerita personal untuk section About Me.</div>
            @error('about') <div class="error" role="alert">{{ $message }}</div> @enderror
        </div>

        <div class="form-row">
            <div class="field">
                <label for="profile_image">Foto Hero</label>
                @if ($profile->profile_image_url)
                    <img class="thumb" src="{{ $profile->profile_image_url }}" alt="Foto Hero saat ini">
                @endif
                <input id="profile_image" name="profile_image" type="file" accept="image/jpeg,image/png,image/webp">
                <div class="hint">Tampil di sisi kanan Hero. Pilih foto yang menghadap ke kiri, jangan di-mirror. JPG, PNG, atau WebP, maksimal 8 MB. Kosongkan kalau tidak ingin mengganti.</div>
                @error('profile_image') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="about_image">Foto About</label>
                @if ($profile->about_image_url)
                    <img class="thumb" src="{{ $profile->about_image_url }}" alt="Foto About saat ini">
                @endif
                <input id="about_image" name="about_image" type="file" accept="image/jpeg,image/png,image/webp">
                <div class="hint">Harus berbeda dari foto Hero. JPG, PNG, atau WebP, maksimal 8 MB.</div>
                @error('about_image') <div class="error" role="alert">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
        </div>
    </form>
@endsection