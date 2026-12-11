<x-guest-layout>
    <div class="afc-card" style="max-width: 480px; margin: 0 auto; padding: 32px;">
        <h1 style="margin: 0 0 8px; font-size: 20px; font-weight: 700; color: var(--text-primary);">Verifikasi Alamat Email</h1>
        <p style="margin: 0 0 20px; font-size: 14px; color: var(--text-secondary);">
            Silakan verifikasi alamat email Anda dengan mengklik tautan yang telah dikirim ke kotak masuk Anda.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="afc-badge afc-badge-success" role="status" style="width: 100%; margin-bottom: 16px; padding: 10px 12px;">
                Tautan verifikasi baru telah dikirim ke email Anda.
            </div>
        @endif

        <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center;">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="afc-btn afc-btn-primary">Kirim Ulang Email Verifikasi</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="afc-btn afc-btn-ghost">Keluar</button>
            </form>
        </div>
    </div>
</x-guest-layout>
