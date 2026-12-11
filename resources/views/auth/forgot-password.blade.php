<x-guest-layout>
    <div class="afc-card" style="max-width: 460px; margin: 0 auto; padding: 32px;">
        <h1 style="margin: 0 0 6px; font-size: 20px; font-weight: 700; color: var(--text-primary);">Reset Kata Sandi</h1>
        <p style="margin: 0 0 20px; font-size: 13px; color: var(--text-muted);">Masukkan alamat email Anda untuk menerima tautan reset kata sandi.</p>

        @if (session('status'))
            <div class="afc-badge afc-badge-success" role="status" style="width: 100%; margin-bottom: 16px; padding: 10px 12px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf

            <div class="afc-field">
                <label for="email" class="afc-label">Email <span class="afc-label-req">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="afc-input" placeholder="nama@bandara.id">
                @error('email')
                    <span class="afc-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="afc-btn afc-btn-primary afc-btn-lg" style="width: 100%;">Kirim Tautan Reset</button>
            <a href="{{ route('login') }}" class="afc-btn afc-btn-ghost" style="width: 100%;">Kembali ke Halaman Masuk</a>
        </form>
    </div>
</x-guest-layout>
