<script>
    (function () {
        // Navigation dropdown menus
        const dropdownGroups = document.querySelectorAll('[data-dropdown-group]');

        function closeAllDropdowns() {
            dropdownGroups.forEach(function (group) {
                const btn = group.querySelector('button[aria-haspopup="true"]');
                const menu = group.querySelector('[role="menu"]');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                if (menu) menu.hidden = true;
            });
        }

        dropdownGroups.forEach(function (group) {
            const btn = group.querySelector('button[aria-haspopup="true"]');
            const menu = group.querySelector('[role="menu"]');
            if (!btn || !menu) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const willOpen = menu.hidden;
                closeAllDropdowns();
                menu.hidden = !willOpen;
                btn.setAttribute('aria-expanded', String(willOpen));
            });
        });

        document.addEventListener('click', closeAllDropdowns);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        // Theme toggle (Light / Dark mode)
        const btnTheme = document.getElementById('btn-toggle-theme');
        const iconTheme = document.getElementById('icon-theme');

        function syncThemeButton() {
            const isDark = document.documentElement.classList.contains('dark');
            if (iconTheme) iconTheme.textContent = isDark ? 'light_mode' : 'dark_mode';
            if (btnTheme) {
                btnTheme.setAttribute('aria-pressed', String(isDark));
                btnTheme.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
            }
        }

        syncThemeButton();

        if (btnTheme) {
            btnTheme.addEventListener('click', function () {
                const nextDark = !document.documentElement.classList.contains('dark');
                document.documentElement.classList.toggle('dark', nextDark);
                try {
                    localStorage.setItem('diklit_theme', nextDark ? 'dark' : 'light');
                } catch (e) {}
                syncThemeButton();
            });
        }

        // Color theme switcher (Pink / Hijau / Burgundy)
        const allowedColorThemes = ['pink', 'green', 'burgundy'];
        const colorThemeOptions = document.querySelectorAll('[data-color-theme-option]');

        function syncColorThemeUI() {
            const current = document.documentElement.getAttribute('data-color-theme') || 'pink';
            colorThemeOptions.forEach(function (opt) {
                const isActive = opt.getAttribute('data-color-theme-option') === current;
                opt.setAttribute('aria-checked', String(isActive));
                opt.classList.toggle('bg-brand-pink-soft/60', isActive);
                const check = opt.querySelector('[data-theme-check]');
                if (check) check.classList.toggle('hidden', !isActive);
            });
        }

        syncColorThemeUI();

        colorThemeOptions.forEach(function (opt) {
            opt.addEventListener('click', function () {
                const chosen = opt.getAttribute('data-color-theme-option') || 'pink';
                const nextTheme = allowedColorThemes.includes(chosen) ? chosen : 'pink';
                document.documentElement.setAttribute('data-color-theme', nextTheme);
                try {
                    localStorage.setItem('diklit_color_theme', nextTheme);
                } catch (e) {}
                syncColorThemeUI();
                closeAllDropdowns();
            });
        });

        // Revenue visibility & date-range filter toggle
        const btnToggle = document.getElementById('btn-toggle-visibility');
        const iconVis = document.getElementById('icon-visibility');
        const labelVis = document.getElementById('label-visibility');
        const sensitiveEls = document.querySelectorAll('[data-sensitive-amount]');
        const btnDateRange = document.getElementById('btn-toggle-date-range');
        const dateRangeForm = document.getElementById('dashboard-date-range-form');

        if (btnDateRange && dateRangeForm) {
            btnDateRange.addEventListener('click', function () {
                const willShow = dateRangeForm.hidden;
                dateRangeForm.hidden = !willShow;
                btnDateRange.setAttribute('aria-expanded', String(willShow));
            });
        }

        if (!btnToggle) return;

        let isVisible = true;

        function renderAmounts() {
            sensitiveEls.forEach(function (el) {
                el.classList.remove('animate-value-swap');
                void el.offsetWidth;
                if (isVisible) {
                    el.textContent = el.getAttribute('data-actual-val') || el.getAttribute('data-month-val') || el.textContent;
                } else {
                    el.textContent = el.getAttribute('data-masked');
                }
                el.classList.add('animate-value-swap');
            });
        }

        btnToggle.addEventListener('click', function () {
            isVisible = !isVisible;
            btnToggle.setAttribute('aria-pressed', String(!isVisible));
            btnToggle.setAttribute(
                'aria-label',
                isVisible ? 'Sembunyikan nominal pendapatan' : 'Tampilkan nominal pendapatan'
            );
            if (iconVis) iconVis.textContent = isVisible ? 'visibility' : 'visibility_off';
            if (labelVis) labelVis.textContent = isVisible ? 'Sembunyikan' : 'Tampilkan';
            renderAmounts();
        });
    })();
</script>
