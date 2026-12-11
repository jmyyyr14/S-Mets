<x-guest-layout>
    <div class="afc-card" style="max-width: 460px; margin: 0 auto; padding: 32px;">
        <h1 style="margin: 0 0 6px; font-size: 20px; font-weight: 700; color: var(--text-primary);">Konfirmasi Kata Sandi</h1>
        <p style="margin: 0 0 20px; font-size: 13px; color: var(--text-muted);">Area ini dilindungi. Masukkan kata sandi Anda untuk melanjutkan.</p>

        <form method="POST" action="{{ route('password.confirm') }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            <div class="afc-field">
                <label for="password" class="afc-label">Kata Sandi <span class="afc-label-req">*</span></label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="afc-input">
                @error('password')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="afc-btn afc-btn-primary afc-btn-lg" style="width: 100%;">Konfirmasi</button>
        </form>
    </div>
</x-guest-layout>
