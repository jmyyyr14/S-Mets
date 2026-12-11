@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Profil Saya</h1>
        <p class="afc-page-subtitle">Kelola informasi akun dan preferensi tampilan</p>
    </div>
    <a href="{{ route('profile.password') }}" class="afc-btn afc-btn-secondary">Ubah Kata Sandi</a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="afc-card">
        @csrf
        @method('PUT')
        <div class="afc-card-header">
            <h2 class="afc-card-title">Informasi Akun</h2>
        </div>
        <div class="afc-card-body" style="display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                @if ($user->photo)
                    <img src="{{ asset('uploads/profile/' . $user->photo) }}" alt="Foto profil {{ $user->name }}" width="56" height="56" style="width: 56px; height: 56px; border-radius: var(--radius-md); object-fit: cover; border: 1px solid var(--border-default);">
                @else
                    <div aria-hidden="true" style="width: 56px; height: 56px; border-radius: var(--radius-md); background: var(--accent); color: var(--accent-fg); font-size: 18px; font-weight: 700; display: flex; align-items: center; justify-content: center;">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <strong style="font-size: 15px;">{{ $user->name }}</strong>
                    <div style="font-size: 13px; color: var(--text-muted);">{{ $user->email }}</div>
                </div>
            </div>

            <div class="afc-field">
                <label for="name" class="afc-label">Nama Lengkap <span class="afc-label-req">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="afc-input">
                @error('name') <span class="afc-error">{{ $message }}</span> @enderror
            </div>

            <div class="afc-field">
                <label for="email" class="afc-label">Email <span class="afc-label-req">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="afc-input">
                @error('email') <span class="afc-error">{{ $message }}</span> @enderror
            </div>

            <div class="afc-field">
                <label for="photo" class="afc-label">Foto Profil</label>
                <input id="photo" type="file" name="photo" accept="image/png,image/jpeg" class="afc-input">
                <span class="afc-hint">Format JPG atau PNG, maksimal 2 MB.</span>
                @error('photo') <span class="afc-error">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="afc-modal-footer">
            <button type="submit" class="afc-btn afc-btn-primary">Simpan Profil</button>
        </div>
    </form>

    <section class="afc-card" style="align-self: start;">
        <div class="afc-card-header">
            <h2 class="afc-card-title">Preferensi Tema Tampilan</h2>
        </div>
        <div class="afc-card-body" style="display: flex; flex-direction: column; gap: 12px;">
            <p style="margin: 0; font-size: 13px; color: var(--text-secondary);">
                Pilih tema terang untuk penggunaan di lapangan atau tema gelap untuk ruang kontrol.
            </p>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                <button type="button" class="afc-btn afc-btn-secondary" data-theme-option="light" onclick="window.afcSetTheme('light')">Terang</button>
                <button type="button" class="afc-btn afc-btn-secondary" data-theme-option="dark" onclick="window.afcSetTheme('dark')">Gelap</button>
                <button type="button" class="afc-btn afc-btn-secondary" data-theme-option="system" onclick="window.afcSetTheme('system')">Sistem</button>
            </div>
        </div>
    </section>
</div>
@endsection
