<x-guest-layout>
    <div class="afc-card" style="overflow: hidden; display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); box-shadow: var(--shadow-md);">
        <section style="position: relative; padding: 36px 32px; background: #1a1b1f; color: #f8fafc; display: flex; flex-direction: column; justify-content: space-between; gap: 28px; overflow: hidden;">
            {{-- Aviation Radar Rings Motif (R-22: tied to Airport Facility Control) --}}
            <svg width="260" height="260" viewBox="0 0 260 260" fill="none" aria-hidden="true" style="position: absolute; right: -70px; bottom: -70px; opacity: 0.14; pointer-events: none;">
                <circle cx="130" cy="130" r="110" stroke="#38bdf8" stroke-width="1.5"/>
                <circle cx="130" cy="130" r="75" stroke="#38bdf8" stroke-width="1.5" stroke-dasharray="4 4"/>
                <circle cx="130" cy="130" r="40" stroke="#38bdf8" stroke-width="1.5"/>
                <line x1="130" y1="10" x2="130" y2="250" stroke="#38bdf8" stroke-width="1"/>
                <line x1="10" y1="130" x2="250" y2="130" stroke="#38bdf8" stroke-width="1"/>
            </svg>

            <div style="position: relative; z-index: 1;">
                <div style="display: inline-flex; align-items: center; gap: 11px; margin-bottom: 24px;">
                    <span class="afc-brand-mark" aria-hidden="true">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                        </svg>
                    </span>
                    <div>
                        <strong style="font-size: 16px; color: #f8fafc; display: block; line-height: 1.1;">S-mets</strong>
                        <span style="font-size: 11px; color: #94a3b8;">Smart Maintenance System</span>
                    </div>
                </div>
                <h1 style="margin: 0 0 12px; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; color: #f8fafc; line-height: 1.25;">Airport Facility Control</h1>
                <p style="margin: 0; font-size: 14px; color: #cbd5e1; line-height: 1.65;">
                    Pemantauan kondisi peralatan bandara untuk divisi Technology dan Equipment, pencatatan maintenance, serta pelaporan kerusakan lapangan.
                </p>
            </div>

            <div style="position: relative; z-index: 1; font-size: 12px; color: #94a3b8; border-top: 1px solid rgba(148, 163, 184, 0.2); padding-top: 14px; display: flex; justify-content: space-between;">
                <span>Bandar Udara Depati Amir</span>
                <span class="tabular-nums">PGK</span>
            </div>
        </section>

        <section style="padding: 36px 32px; background: var(--bg-surface);">
            <h2 style="margin: 0 0 4px; font-size: 20px; font-weight: 700; color: var(--text-primary);">Masuk ke Sistem</h2>
            <p style="margin: 0 0 24px; font-size: 13px; color: var(--text-muted);">Gunakan akun operator atau teknisi yang terdaftar.</p>

            @if (session('status'))
                <div class="afc-badge afc-badge-success" role="status" style="width: 100%; margin-bottom: 16px; padding: 10px 12px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 16px;">
                @csrf

                <div class="afc-field">
                    <label for="email" class="afc-label">Email <span class="afc-label-req">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="afc-input" placeholder="nama@bandara.id">
                    @error('email')
                        <span class="afc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="afc-field">
                    <label for="password" class="afc-label">Kata Sandi <span class="afc-label-req">*</span></label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="afc-input" placeholder="Masukkan kata sandi">
                    @error('password')
                        <span class="afc-error">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                    <label for="remember_me" style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-secondary);">
                        <input id="remember_me" type="checkbox" name="remember" style="width: 16px; height: 16px;">
                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size: 13px; font-weight: 600; color: var(--accent-text); text-decoration: none;">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                <button type="submit" class="afc-btn afc-btn-primary afc-btn-lg" style="width: 100%; margin-top: 4px;">
                    Masuk ke Dashboard
                </button>

                @if (Route::has('register'))
                    <p style="margin: 4px 0 0; text-align: center; font-size: 13px; color: var(--text-muted);">
                        Belum punya akun?
                        <a href="{{ route('register') }}" style="font-weight: 600; color: var(--accent-text); text-decoration: none;">Daftar akun baru</a>
                    </p>
                @endif
            </form>
        </section>
    </div>
</x-guest-layout>
