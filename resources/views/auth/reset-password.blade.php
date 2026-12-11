<x-guest-layout>
    <div class="afc-card" style="max-width: 460px; margin: 0 auto; padding: 32px;">
        <h1 style="margin: 0 0 6px; font-size: 20px; font-weight: 700; color: var(--text-primary);">Buat Kata Sandi Baru</h1>
        <p style="margin: 0 0 20px; font-size: 13px; color: var(--text-muted);">Masukkan kata sandi baru untuk akun Anda.</p>

        <form method="POST" action="{{ route('password.store') }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="afc-field">
                <label for="email" class="afc-label">Email <span class="afc-label-req">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus class="afc-input">
                @error('email')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="afc-field">
                <label for="password" class="afc-label">Kata Sandi Baru <span class="afc-label-req">*</span></label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="afc-input">
                @error('password')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="afc-field">
                <label for="password_confirmation" class="afc-label">Konfirmasi Kata Sandi <span class="afc-label-req">*</span></label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="afc-input">
                @error('password_confirmation')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="afc-btn afc-btn-primary afc-btn-lg" style="width: 100%;">Simpan Kata Sandi</button>
        </form>
    </div>
</x-guest-layout>
