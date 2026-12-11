@extends('layouts.app')

@section('title', 'Pengaturan Kata Sandi')

@section('breadcrumb')
    <a href="{{ route('profile.index') }}">Profil Saya</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">Kata Sandi</span>
@endsection

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Pengaturan Kata Sandi</h1>
        <p class="afc-page-subtitle">Perbarui kata sandi akun Anda secara berkala</p>
    </div>
    <a href="{{ route('profile.index') }}" class="afc-btn afc-btn-secondary">Kembali ke Profil</a>
</div>

<form action="{{ route('profile.password.update') }}" method="POST" class="afc-card" style="max-width: 520px;">
    @csrf
    @method('PUT')

    <div class="afc-card-body" style="display: flex; flex-direction: column; gap: 16px;">
        <div class="afc-field">
            <label for="current_password" class="afc-label">Kata Sandi Saat Ini <span class="afc-label-req">*</span></label>
            <input id="current_password" type="password" name="current_password" required class="afc-input">
            @error('current_password') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="password" class="afc-label">Kata Sandi Baru <span class="afc-label-req">*</span></label>
            <input id="password" type="password" name="password" required minlength="8" class="afc-input">
            <span class="afc-hint">Minimal 8 karakter.</span>
            @error('password') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="password_confirmation" class="afc-label">Konfirmasi Kata Sandi Baru <span class="afc-label-req">*</span></label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="afc-input">
        </div>
    </div>

    <div class="afc-modal-footer">
        <button type="submit" class="afc-btn afc-btn-primary">Simpan Kata Sandi</button>
    </div>
</form>
@endsection
