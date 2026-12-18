<?php

namespace App\Support;

use App\Models\FormQuestion;
use App\Models\Pelatihan;
use Throwable;

class DiklitFormDefaults
{
    /**
     * Load questions from database if available, otherwise return module defaults.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function resolveQuestions(string $module): array
    {
        try {
            $rows = FormQuestion::forModule($module)->get();

            $questions = $rows->isNotEmpty()
                ? $rows->map(fn (FormQuestion $q) => $q->toBuilderArray())->all()
                : self::forModule($module);
        } catch (Throwable) {
            $questions = self::forModule($module);
        }

        if ($module === FormQuestion::MODULE_PELATIHAN) {
            $questions = self::applyActiveTrainingOptions($questions);
        }

        return self::ensureLockedEmailQuestion($module, $questions);
    }

    public static function lockedEmailKey(string $module): string
    {
        return match ($module) {
            FormQuestion::MODULE_PELATIHAN => 'plt-7',
            FormQuestion::MODULE_MAGANG => 'mg-email',
            FormQuestion::MODULE_PENELITIAN => 'pnl-email',
            default => 'email',
        };
    }

    /**
     * Guarantee every module contains its required, locked Email question.
     *
     * @param  array<int, array<string, mixed>>  $questions
     * @return array<int, array<string, mixed>>
     */
    public static function ensureLockedEmailQuestion(string $module, array $questions): array
    {
        $lockedKey = self::lockedEmailKey($module);
        $found = false;

        foreach ($questions as &$q) {
            $isLockedEmail = ($q['id'] ?? null) === $lockedKey
                || (! empty($q['locked']) && ($q['subtype'] ?? '') === 'email');

            if ($isLockedEmail) {
                $q['id'] = $lockedKey;
                $q['type'] = 'freetext';
                $q['subtype'] = 'email';
                $q['required'] = true;
                $q['locked'] = true;
                $found = true;
            } else {
                $q['locked'] = (bool) ($q['locked'] ?? false);
            }
        }
        unset($q);

        if (! $found) {
            $questions[] = [
                'id' => $lockedKey,
                'label' => 'Email',
                'type' => 'freetext',
                'subtype' => 'email',
                'required' => true,
                'locked' => true,
                'placeholder' => 'Contoh: nama@email.com',
                'options' => [],
                'accept' => '',
                'maxSizeMb' => 2,
            ];
        }

        return array_values($questions);
    }

    /**
     * Replace Nama Pelatihan dropdown options with trainings currently inside their registration period.
     *
     * @param  array<int, array<string, mixed>>  $questions
     * @return array<int, array<string, mixed>>
     */
    private static function applyActiveTrainingOptions(array $questions): array
    {
        try {
            if (! Pelatihan::query()->exists()) {
                return $questions;
            }

            $openNames = Pelatihan::openForRegistration()->pluck('name')->all();

            foreach ($questions as &$q) {
                if (($q['id'] ?? null) === 'plt-1' || mb_strtolower((string) ($q['label'] ?? '')) === 'nama pelatihan') {
                    $q['options'] = $openNames;
                }
            }
        } catch (Throwable) {
            // Keep default options when database is unavailable
        }

        return $questions;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function forModule(string $module): array
    {
        return match ($module) {
            FormQuestion::MODULE_PELATIHAN => [
                [
                    'id' => 'plt-1',
                    'label' => 'Nama Pelatihan',
                    'type' => 'option',
                    'subtype' => 'select',
                    'required' => true,
                    'placeholder' => 'Pilih program pelatihan',
                    'options' => [
                        'BTCLS (Basic Trauma Cardiac Life Support)',
                        'Pelatihan K3RS & Tanggap Darurat',
                        'Manajemen Mutu & Keselamatan Pasien',
                        'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-2',
                    'label' => 'Nama Lengkap (Beserta Gelar)',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Contoh: Ns. Siti Rahmawati, S.Kep',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-3',
                    'label' => 'NIK (Nomor Induk KTP)',
                    'type' => 'freetext',
                    'subtype' => 'number',
                    'required' => true,
                    'placeholder' => 'Masukkan 16 digit NIK sesuai KTP',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-4',
                    'label' => 'Asal Instansi',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Contoh: RSD dr. Soebandi Jember / RSUD Kalisat',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-5',
                    'label' => 'Alamat',
                    'type' => 'freetext',
                    'subtype' => 'textarea',
                    'required' => true,
                    'placeholder' => 'Masukkan alamat domisili lengkap',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-6',
                    'label' => 'Nomor Hand Phone (WA Aktif)',
                    'type' => 'freetext',
                    'subtype' => 'tel',
                    'required' => true,
                    'placeholder' => 'Contoh: 081234567890',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-7',
                    'label' => 'Email',
                    'type' => 'freetext',
                    'subtype' => 'email',
                    'required' => true,
                    'locked' => true,
                    'placeholder' => 'Contoh: nama@email.com',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-8',
                    'label' => 'Bukti Pembayaran',
                    'type' => 'file',
                    'subtype' => 'file',
                    'required' => true,
                    'placeholder' => 'Unggah bukti transfer pembayaran pelatihan',
                    'options' => [],
                    'accept' => '.jpg,.jpeg,.png,.pdf',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'plt-9',
                    'label' => 'Nominal Pembayaran',
                    'type' => 'freetext',
                    'subtype' => 'number',
                    'required' => true,
                    'placeholder' => 'Contoh: 1500000',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
            ],
            FormQuestion::MODULE_MAGANG => [
                [
                    'id' => 'mg-1',
                    'label' => 'Nama',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Masukkan nama lengkap peserta magang',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-2',
                    'label' => 'Asal Instansi / Institusi / Mandiri',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Contoh: Universitas Jember / SMK Kesehatan / Mandiri',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-email',
                    'label' => 'Email',
                    'type' => 'freetext',
                    'subtype' => 'email',
                    'required' => true,
                    'locked' => true,
                    'placeholder' => 'Contoh: nama@email.com',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-3',
                    'label' => 'Tujuan Lokasi Magang',
                    'type' => 'option',
                    'subtype' => 'select',
                    'required' => true,
                    'placeholder' => 'Pilih unit / lokasi magang',
                    'options' => [
                        'IGD & Intensif',
                        'Rawat Inap',
                        'Laboratorium Klinik',
                        'Instalasi Farmasi',
                        'Rekam Medis & PDE',
                        'Manajemen & Administrasi RS',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-4',
                    'label' => 'Tanggal Magang',
                    'type' => 'date',
                    'subtype' => 'daterange',
                    'required' => true,
                    'placeholder' => '',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-5',
                    'label' => 'Lama Magang',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Contoh: 4 Minggu / 1 Bulan',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-6',
                    'label' => 'Biaya',
                    'type' => 'freetext',
                    'subtype' => 'number',
                    'required' => true,
                    'placeholder' => 'Contoh: 500000',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'mg-7',
                    'label' => 'Keterangan',
                    'type' => 'freetext',
                    'subtype' => 'textarea',
                    'required' => false,
                    'placeholder' => 'Catatan tambahan (surat pengantar, kebutuhan khusus, dll.)',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
            ],
            FormQuestion::MODULE_PENELITIAN => [
                [
                    'id' => 'pnl-1',
                    'label' => 'Nama Lengkap',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Masukkan nama lengkap beserta gelar (jika ada)',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-2',
                    'label' => 'Nomor HP',
                    'type' => 'freetext',
                    'subtype' => 'tel',
                    'required' => true,
                    'placeholder' => 'Contoh: 081234567890',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-email',
                    'label' => 'Email',
                    'type' => 'freetext',
                    'subtype' => 'email',
                    'required' => true,
                    'locked' => true,
                    'placeholder' => 'Contoh: nama@email.com',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-3',
                    'label' => 'Asal Institusi Peneliti',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Contoh: Universitas Jember / RSD dr. Soebandi',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-4',
                    'label' => 'Institusi Peneliti',
                    'type' => 'option',
                    'subtype' => 'select',
                    'required' => true,
                    'placeholder' => 'Pilih kategori institusi peneliti',
                    'options' => [
                        'Akademisi',
                        'OPD',
                        'LSM/NGO',
                        'Internal Rumah Sakit',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-5',
                    'label' => 'Jenis Penelitian',
                    'type' => 'option',
                    'subtype' => 'radio',
                    'required' => true,
                    'placeholder' => '',
                    'options' => [
                        'Kuantitatif',
                        'Kualitatif',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-6',
                    'label' => 'Kelompok Profesi',
                    'type' => 'option',
                    'subtype' => 'select',
                    'required' => true,
                    'placeholder' => 'Pilih kelompok profesi',
                    'options' => [
                        'Dosen',
                        'Mahasiswa',
                        'Staf Medis / Dokter',
                        'Perawat / Bidan',
                        'Nakes Lain',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-7',
                    'label' => 'Jenis Pendidikan (Jika Mahasiswa)',
                    'type' => 'option',
                    'subtype' => 'select',
                    'required' => false,
                    'placeholder' => 'Pilih jenjang pendidikan mahasiswa',
                    'options' => [
                        'Mahasiswa D3/D4',
                        'Mahasiswa S1',
                        'Mahasiswa S2',
                        'Mahasiswa S3',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-8',
                    'label' => 'Judul Penelitian',
                    'type' => 'freetext',
                    'subtype' => 'textarea',
                    'required' => true,
                    'placeholder' => 'Tuliskan judul penelitian secara lengkap',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-9',
                    'label' => 'Pengambilan Data',
                    'type' => 'option',
                    'subtype' => 'radio',
                    'required' => true,
                    'placeholder' => '',
                    'options' => [
                        'Studi Pendahuluan',
                        'Penelitian',
                    ],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-10',
                    'label' => 'Apakah anda puas dengan pelayanan di bidang diklit? (1. Kurang Puas, 2. Puas, 3. Sangat Puas)',
                    'type' => 'option',
                    'subtype' => 'radio',
                    'required' => true,
                    'placeholder' => '',
                    'options' => ['1', '2', '3'],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-11',
                    'label' => 'Bukti Mengikuti / Follow Media Sosial RSD dr. Soebandi Jember',
                    'type' => 'file',
                    'subtype' => 'file',
                    'required' => true,
                    'placeholder' => 'Unggah tangkapan layar bukti follow media sosial',
                    'options' => [],
                    'accept' => '.jpg,.jpeg,.png,.pdf',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'pnl-12',
                    'label' => 'Bukti Pembayaran',
                    'type' => 'file',
                    'subtype' => 'file',
                    'required' => true,
                    'placeholder' => 'Unggah bukti pembayaran resmi',
                    'options' => [],
                    'accept' => '.jpg,.jpeg,.png,.pdf',
                    'maxSizeMb' => 2,
                ],
            ],
            default => [],
        };
    }
}
