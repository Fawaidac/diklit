<!-- Right Login Form Panel -->
<div class="lg:col-span-6 p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-light-surface-container-lowest">
    <div class="w-full max-w-md mx-auto flex flex-col gap-gutter-lg">
        <!-- Heading -->
        <div class="flex flex-col gap-1">
            <h2 class="font-display text-headline-md text-light-on-surface">Selamat Datang</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Masuk untuk mengakses sistem Bidang Diklit RSD dr. Soebandi Jember.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-lg bg-light-error-container px-4 py-3 text-light-on-error-container flex items-start gap-2.5">
                <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">error</span>
                <div class="flex flex-col gap-0.5 font-body text-body-sm">
                    @foreach ($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <!-- Username -->
            <div class="flex flex-col gap-1.5">
                <label for="username" class="font-label text-label-md text-light-on-surface">Username</label>
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">person</span>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username"
                        placeholder="Masukkan username.."
                        class="w-full rounded-lg border border-light-outline-variant/50 bg-light-background/80 pl-10 pr-4 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
                </div>
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">lock</span>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        placeholder="Masukkan kata sandi.."
                        class="w-full rounded-lg border border-light-outline-variant/50 bg-light-background/80 pl-10 pr-11 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
                    <button id="btn-toggle-login-password" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary transition-colors">
                        <span id="icon-login-password" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between gap-2 pt-0.5">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                        class="rounded border-light-outline-variant text-light-primary focus:ring-brand-pink">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Ingat saya di perangkat ini</span>
                </label>

                <button id="btn-forgot-password" type="button"
                    class="font-label text-label-md text-light-primary hover:underline">
                    Lupa sandi?
                </button>
            </div>

            <!-- Forgot Password Info Banner -->
            <div id="forgot-password-info" hidden=""
                class="rounded-lg bg-brand-pink-soft px-3.5 py-2.5 text-body-sm text-light-on-primary-container flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">info</span>
                <span>Hubungi Admin PDE / Bidang Diklit untuk reset kata sandi akun Anda.</span>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="mt-2 w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-gradient-to-r from-[#8A2440] via-[#AC3F5B] to-[#D4637F] text-white font-label text-label-lg shadow-card transition-all duration-state-change hover:opacity-95 active:scale-[0.99]">
                <span>Masuk ke Dashboard</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </button>
        </form>

        <div class="pt-2 text-center">
            <a href="{{ route('dashboard') }}" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary transition-colors">
                Kembali ke beranda dashboard
            </a>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('btn-toggle-login-password');
            const toggleIcon = document.getElementById('icon-login-password');
            const forgotBtn = document.getElementById('btn-forgot-password');
            const forgotInfo = document.getElementById('forgot-password-info');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.setAttribute('aria-pressed', String(isHidden));
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    if (toggleIcon) toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
                });
            }

            if (forgotBtn && forgotInfo) {
                forgotBtn.addEventListener('click', function () {
                    forgotInfo.hidden = !forgotInfo.hidden;
                });
            }
        })();
    </script>
@endpush
