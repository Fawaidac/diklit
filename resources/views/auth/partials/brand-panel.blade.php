<!-- Left Brand Showcase Panel -->
<div class="lg:col-span-6 relative p-8 sm:p-10 text-white flex flex-col justify-between gap-gutter-lg bg-gradient-to-br from-[#8A2440] via-[#AC3F5B] to-[#D4637F] dark:from-[#4C1223] dark:via-[#6F1E35] dark:to-[#993350]">
    <div class="flex flex-col gap-gutter-lg">
        <!-- Top System Pill -->
        <div>
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 font-label text-label-sm text-white">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Bidang Diklit &middot; RSD dr. Soebandi Jember</span>
            </span>
        </div>

        <!-- Headline & Subtitle -->
        <div class="flex flex-col gap-3">
            <h1 class="font-display text-headline-lg sm:text-[34px] sm:leading-[42px] font-semibold tracking-tight text-white text-balance">
                Portal Pendidikan, Pelatihan &amp; Penelitian.
            </h1>
            <p class="font-body text-body-md text-white/85 leading-relaxed">
                Platform terintegrasi Bidang Diklit RSD dr. Soebandi Jember untuk pengelolaan pendaftaran, peserta, dan rekapitulasi kegiatan pendidikan klinik.
            </p>
        </div>

        <!-- Public Registration Form Links -->
        <div class="flex flex-col gap-3 pt-1">
            <span class="font-label text-[11px] uppercase tracking-wider text-white/75">
                Formulir Pendaftaran Online (Tanpa Login)
            </span>

            <a href="{{ route('public.pelatihan.form') }}"
                class="group rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 p-3.5 flex items-center justify-between gap-3 transition-all duration-state-change">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-white/15 border border-white/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md text-white" aria-hidden="true">model_training</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <h2 class="font-label text-label-lg text-white">Pendaftaran Pelatihan</h2>
                        <p class="font-body text-body-sm text-white/80">
                            Formulir pendaftaran workshop kompetensi &amp; sertifikasi SDM.
                        </p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-title-md text-white/80 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true">arrow_forward</span>
            </a>

            <a href="{{ route('public.magang_mandiri.form') }}"
                class="group rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 p-3.5 flex items-center justify-between gap-3 transition-all duration-state-change">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-white/15 border border-white/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md text-white" aria-hidden="true">person_add</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <h2 class="font-label text-label-lg text-white">Pendaftaran Magang Mandiri</h2>
                        <p class="font-body text-body-sm text-white/80">
                            Pendaftaran magang mandiri (berbayar) &amp; unggah berkas persyaratan.
                        </p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-title-md text-white/80 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true">arrow_forward</span>
            </a>

            <a href="{{ route('public.magang_mitra.form') }}"
                class="group rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 p-3.5 flex items-center justify-between gap-3 transition-all duration-state-change">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-white/15 border border-white/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md text-white" aria-hidden="true">handshake</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <h2 class="font-label text-label-lg text-white">Pendaftaran Magang Mitra</h2>
                        <p class="font-body text-body-sm text-white/80">
                            Pengajuan magang peserta dari institusi mitra kerja sama RS.
                        </p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-title-md text-white/80 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true">arrow_forward</span>
            </a>

            <a href="{{ route('public.penelitian.form') }}"
                class="group rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 p-3.5 flex items-center justify-between gap-3 transition-all duration-state-change">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-white/15 border border-white/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md text-white" aria-hidden="true">science</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <h2 class="font-label text-label-lg text-white">Pendaftaran Penelitian</h2>
                        <p class="font-body text-body-sm text-white/80">
                            Pengajuan izin penelitian, studi pendahuluan, dan kaji etik.
                        </p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-title-md text-white/80 group-hover:translate-x-0.5 transition-transform shrink-0" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Bottom Info Box & Footer -->
    <div class="flex flex-col gap-5 pt-2">
        <div class="rounded-lg bg-white/10 border border-white/15 p-4 flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2 text-label-sm text-white/90">
                <span class="inline-flex items-center gap-1.5 font-label">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">verified_user</span>
                    <span>Sistem Terpadu Bidang Diklit</span>
                </span>
                <span class="font-mono text-white/75">RSD dr. Soebandi</span>
            </div>
            <p class="font-body text-body-sm text-white/85 leading-relaxed">
                &ldquo;Seluruh data pendaftaran pelatihan, magang, dan penelitian dikelola secara terstruktur dan aman oleh Bidang Diklit RSD dr. Soebandi Jember.&rdquo;
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-body-sm text-white/75 pt-1">
            <span>&copy; 2026 RSD dr. Soebandi Jember. Hak cipta dilindungi.</span>
            <span>Bidang Diklit Integrated System</span>
        </div>
    </div>
</div>
