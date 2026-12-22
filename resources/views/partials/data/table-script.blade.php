<script>
    window.DiklitDataTable = {
        escapeHtml: function (str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },
        formatRupiah: function (amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        },
        statusBadge: function (status) {
            switch (status) {
                case 'Terverifikasi':
                    return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300';
                case 'Sedang dalam Proses':
                case 'Berjalan':
                    return 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300';
                case 'Menunggu':
                    return 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300';
                case 'Selesai':
                    return 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300';
                case 'Ditolak':
                    return 'bg-brand-pink-soft text-light-primary';
                default:
                    return 'bg-light-background text-light-on-surface-variant';
            }
        },
        renderStatusNote: function (note) {
            if (!note) return '';
            return '<div><span class="text-body-sm text-light-on-surface-variant">Catatan Status</span><p class="font-body text-body-md text-light-on-surface">' + this.escapeHtml(note) + '</p></div>';
        },
        bindStatusUpdater: function (options) {
            const self = this;
            const form = document.getElementById('participant-status-form');
            const selectEl = document.getElementById('modal-status-select');
            const noteEl = document.getElementById('modal-status-note');
            const submitBtn = document.getElementById('btn-save-status');
            const recipientEl = document.getElementById('modal-status-recipient');
            const hintTextEl = document.getElementById('modal-status-email-hint-text');
            const sampleNoticeEl = document.getElementById('modal-sample-notice');
            const feedbackEl = document.getElementById('modal-status-feedback');

            if (!form || !selectEl || !submitBtn) {
                return { setRow: function () {} };
            }

            let activeRow = null;

            function updateHint() {
                const chosen = selectEl.value;
                const email = activeRow && activeRow.email ? activeRow.email : '';
                if (chosen === 'Terverifikasi' || chosen === 'Ditolak') {
                    hintTextEl.textContent = email
                        ? 'Status "' + chosen + '" akan mengirim notifikasi email ke ' + email + '.'
                        : 'Status "' + chosen + '" memicu notifikasi email (email pendaftar belum tersedia).';
                } else {
                    hintTextEl.textContent = 'Status "' + chosen + '" diperbarui di sistem tanpa mengirim email notifikasi.';
                }
            }

            selectEl.addEventListener('change', updateHint);

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!activeRow || !activeRow.id) return;

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const targetUrl = options.updateUrlTemplate.replace('__ID__', encodeURIComponent(activeRow.id));
                const nextStatus = selectEl.value;
                const nextNote = noteEl ? noteEl.value.trim() : '';

                submitBtn.disabled = true;
                if (feedbackEl) {
                    feedbackEl.hidden = true;
                    feedbackEl.textContent = '';
                }

                try {
                    const res = await fetch(targetUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            status: nextStatus,
                            status_note: nextNote || null,
                        }),
                    });

                    const payload = await res.json().catch(function () { return {}; });
                    if (!res.ok) {
                        throw new Error(payload.message || 'Gagal memperbarui status.');
                    }

                    activeRow.status = payload.status || nextStatus;
                    activeRow.status_note = payload.status_note || '';

                    const badgeEl = document.getElementById('modal-row-status-badge');
                    if (badgeEl) {
                        badgeEl.className = 'inline-flex items-center px-2.5 py-0.5 rounded-md font-label text-label-sm ' + self.statusBadge(activeRow.status);
                        badgeEl.textContent = activeRow.status;
                    }

                    if (feedbackEl) {
                        feedbackEl.hidden = false;
                        feedbackEl.className = 'font-body text-body-sm text-emerald-700 dark:text-emerald-300';
                        feedbackEl.textContent = payload.message || 'Status berhasil diperbarui.';
                    }

                    self.showToast(payload.message || 'Status berhasil diperbarui.');
                    if (typeof options.onUpdated === 'function') {
                        options.onUpdated(activeRow, payload);
                    }
                } catch (err) {
                    if (feedbackEl) {
                        feedbackEl.hidden = false;
                        feedbackEl.className = 'font-body text-body-sm text-rose-600 dark:text-rose-400';
                        feedbackEl.textContent = err.message || 'Terjadi kesalahan saat memperbarui status.';
                    }
                    self.showToast(err.message || 'Gagal memperbarui status.');
                } finally {
                    submitBtn.disabled = !activeRow || !activeRow.id;
                }
            });

            return {
                setRow: function (row) {
                    const scrollBox = document.getElementById('participant-modal-scroll');
                    if (scrollBox) scrollBox.scrollTop = 0;
                    activeRow = row;
                    selectEl.value = row.status || 'Menunggu';
                    if (noteEl) noteEl.value = row.status_note || '';
                    if (recipientEl) recipientEl.textContent = row.email ? row.email : 'Email belum diisi';
                    if (feedbackEl) {
                        feedbackEl.hidden = true;
                        feedbackEl.textContent = '';
                    }
                    const hasDbId = Boolean(row && row.id);
                    submitBtn.disabled = !hasDbId;
                    selectEl.disabled = !hasDbId;
                    if (noteEl) noteEl.disabled = !hasDbId;
                    if (sampleNoticeEl) sampleNoticeEl.hidden = hasDbId;
                    updateHint();
                },
            };
        },
        showToast: function (message) {
            const toastEl = document.getElementById('data-toast');
            const toastText = document.getElementById('data-toast-text');
            if (!toastEl || !toastText) return;
            toastText.textContent = message;
            toastEl.hidden = false;
            clearTimeout(window.__diklitToastTimer);
            window.__diklitToastTimer = setTimeout(function () {
                toastEl.hidden = true;
            }, 2400);
        },
        copyText: async function (text, label) {
            try {
                await navigator.clipboard.writeText(text);
                this.showToast((label || 'Kode') + ' "' + text + '" berhasil disalin.');
            } catch (e) {
                this.showToast('Kode: ' + text);
            }
        },
        openLightbox: function (url, caption) {
            const box = document.getElementById('image-lightbox-modal');
            const img = document.getElementById('lightbox-img');
            const cap = document.getElementById('lightbox-caption');
            const dl = document.getElementById('lightbox-download');
            if (!box || !img) return;
            img.src = url;
            if (cap) cap.textContent = caption || 'Pratinjau Berkas';
            if (dl) dl.href = url;
            box.hidden = false;
        },
        renderFilePreview: function (fileName, fileUrl, label) {
            if (!fileName) {
                return '<p class="font-body text-body-sm text-light-on-surface-variant italic">Belum diunggah</p>';
            }

            const safeName = this.escapeHtml(fileName);
            const isImage = /\.(jpg|jpeg|png|webp|gif)$/i.test(fileName);

            if (fileUrl && isImage) {
                const safeUrl = this.escapeHtml(fileUrl);
                const safeCaption = this.escapeHtml((label ? label + ' — ' : '') + fileName);
                return '<div class="mt-1.5 rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest p-2 flex flex-col gap-2">' +
                    '<button type="button" data-lightbox-url="' + safeUrl + '" data-lightbox-caption="' + safeCaption + '" class="group relative overflow-hidden rounded-md bg-light-background/60 flex items-center justify-center cursor-zoom-in">' +
                        '<img src="' + safeUrl + '" alt="' + safeName + '" class="max-h-44 w-full object-contain rounded-md transition-transform duration-200 group-hover:scale-[1.02]">' +
                    '</button>' +
                    '<div class="flex items-center justify-between gap-2 px-1">' +
                        '<span class="font-mono text-body-sm text-light-on-surface-variant truncate">' + safeName + '</span>' +
                        '<button type="button" data-lightbox-url="' + safeUrl + '" data-lightbox-caption="' + safeCaption + '" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-brand-pink-soft text-light-primary font-label text-label-sm hover:bg-brand-pink-tint transition-colors shrink-0">' +
                            '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">zoom_in</span>' +
                            '<span>Lihat Penuh</span>' +
                        '</button>' +
                    '</div>' +
                '</div>';
            }

            if (fileUrl) {
                const safeUrl = this.escapeHtml(fileUrl);
                return '<div class="mt-1 flex items-center justify-between gap-2 rounded-md border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2">' +
                    '<span class="inline-flex items-center gap-1.5 font-mono text-body-sm text-light-on-surface truncate">' +
                        '<span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">description</span>' +
                        '<span>' + safeName + '</span>' +
                    '</span>' +
                    '<a href="' + safeUrl + '" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-brand-pink-soft text-light-primary font-label text-label-sm hover:bg-brand-pink-tint shrink-0">' +
                        '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span>' +
                        '<span>Buka File</span>' +
                    '</a>' +
                '</div>';
            }

            return '<div class="mt-1 inline-flex items-center gap-2 rounded-md border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-1.5">' +
                '<span class="material-symbols-outlined text-[16px] text-light-outline" aria-hidden="true">' + (isImage ? 'image' : 'description') + '</span>' +
                '<span class="font-mono text-body-sm text-light-on-surface">' + safeName + '</span>' +
                '<span class="text-body-sm text-light-on-surface-variant">(data contoh)</span>' +
            '</div>';
        },
        bindSelection: function (tbody) {
            const selectAllHead = document.getElementById('select-all-head');
            const selectAllBtn = document.getElementById('btn-select-all-rows');
            const selectedBadge = document.getElementById('selected-count-badge');

            function updateSelectedUi() {
                const boxes = Array.from(tbody.querySelectorAll('input[data-row-check]'));
                const checkedCount = boxes.filter(function (cb) { return cb.checked; }).length;
                const allChecked = boxes.length > 0 && checkedCount === boxes.length;

                if (selectAllHead) selectAllHead.checked = allChecked;
                if (selectAllBtn) {
                    selectAllBtn.setAttribute('aria-pressed', String(allChecked));
                    selectAllBtn.classList.toggle('bg-brand-pink-soft', allChecked);
                    selectAllBtn.classList.toggle('text-light-primary', allChecked);
                }
                if (selectedBadge) {
                    selectedBadge.hidden = checkedCount === 0;
                    selectedBadge.textContent = checkedCount + ' dipilih';
                }
            }

            if (selectAllHead) {
                selectAllHead.addEventListener('change', function () {
                    tbody.querySelectorAll('input[data-row-check]').forEach(function (cb) {
                        cb.checked = selectAllHead.checked;
                    });
                    updateSelectedUi();
                });
            }

            if (selectAllBtn) {
                selectAllBtn.addEventListener('click', function () {
                    const boxes = Array.from(tbody.querySelectorAll('input[data-row-check]'));
                    const nextState = !boxes.every(function (cb) { return cb.checked; });
                    boxes.forEach(function (cb) { cb.checked = nextState; });
                    updateSelectedUi();
                });
            }

            tbody.addEventListener('change', function (e) {
                if (e.target.matches('input[data-row-check]')) {
                    updateSelectedUi();
                }
            });

            return updateSelectedUi;
        }
    };

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-lightbox-url]');
        if (trigger) {
            window.DiklitDataTable.openLightbox(
                trigger.getAttribute('data-lightbox-url'),
                trigger.getAttribute('data-lightbox-caption')
            );
            return;
        }

        const lightbox = document.getElementById('image-lightbox-modal');
        if (lightbox && (e.target.closest('#btn-close-lightbox') || e.target === lightbox)) {
            lightbox.hidden = true;
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const lightbox = document.getElementById('image-lightbox-modal');
            if (lightbox && !lightbox.hidden) lightbox.hidden = true;
        }
    });
</script>
