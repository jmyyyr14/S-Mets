<x-guest-layout>
    <div class="afc-card" style="max-width: 460px; margin: 0 auto; padding: 32px;">
        <h1 style="margin: 0 0 4px; font-size: 20px; font-weight: 700; color: var(--text-primary);">Daftar Akun</h1>
        <p style="margin: 0 0 22px; font-size: 13px; color: var(--text-muted);">Buat akun operator atau teknisi Airport Facility Control.</p>

        <form method="POST" action="{{ route('register') }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf

            <div class="afc-field">
                <label for="name" class="afc-label">Nama Lengkap <span class="afc-label-req">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="afc-input" placeholder="Nama lengkap">
                @error('name')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="afc-field">
                <label for="email" class="afc-label">Email <span class="afc-label-req">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="afc-input" placeholder="nama@bandara.id">
                @error('email')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="afc-field">
                <label for="password" class="afc-label">Kata Sandi <span class="afc-label-req">*</span></label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="afc-input" placeholder="Minimal 8 karakter">
                @error('password')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="afc-field">
                <label for="password_confirmation" class="afc-label">Konfirmasi Kata Sandi <span class="afc-label-req">*</span></label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="afc-input" placeholder="Ulangi kata sandi">
                @error('password_confirmation')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="afc-btn afc-btn-primary afc-btn-lg" style="width: 100%;">Daftar</button>

            <p style="margin: 0; text-align: center; font-size: 13px; color: var(--text-muted);">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="font-weight: 600; color: var(--accent-text); text-decoration: none;">Masuk di sini</a>
            </p>
        </form>
    </div>
</x-guest-layout>
