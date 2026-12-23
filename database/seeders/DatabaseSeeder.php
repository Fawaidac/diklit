<?php

namespace Database\Seeders;

use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Models\Pelatihan;
use App\Models\PelatihanRegistration;
use App\Models\PendidikanMitra;
use App\Models\PenelitianRegistration;
use App\Models\User;
use App\Support\DiklitFormDefaults;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedFormQuestions();
        $this->seedPelatihan();
        $this->seedMagang();
        $this->seedPenelitian();
        $this->seedPendidikan();
    }

    private function seedUsers(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Diklit RSD dr. Soebandi',
                'role' => User::ROLE_ADMIN,
                'email' => 'admin@diklit.rsdsoebandi.id',
                'password' => 'soebandi',
            ]
        );

        User::updateOrCreate(
            ['username' => 'direktur'],
            [
                'name' => 'Direktur RSD dr. Soebandi',
                'role' => User::ROLE_DIREKTUR,
                'email' => 'direktur@diklit.rsdsoebandi.id',
                'password' => 'soebandi',
            ]
        );
    }

    private function seedFormQuestions(): void
    {
        $modules = [
            FormQuestion::MODULE_PELATIHAN,
            FormQuestion::MODULE_MAGANG_MANDIRI,
            FormQuestion::MODULE_MAGANG_MITRA,
            FormQuestion::MODULE_PENELITIAN,
        ];

        foreach ($modules as $module) {
            foreach (DiklitFormDefaults::forModule($module) as $index => $item) {
                FormQuestion::updateOrCreate(
                    ['module' => $module, 'question_key' => $item['id']],
                    [
                        'label' => $item['label'],
                        'type' => $item['type'],
                        'subtype' => $item['subtype'],
                        'is_required' => $item['required'],
                        'is_locked' => (bool) ($item['locked'] ?? false),
                        'placeholder' => $item['placeholder'] ?: null,
                        'options' => $item['options'] ?? [],
                        'accept' => $item['accept'] ?: null,
                        'max_size_mb' => $item['maxSizeMb'] ?? 2,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }
    }

    private function seedPelatihan(): void
    {
        $catalog = [
            [
                'code' => 'TRN-BTCLS',
                'name' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'fee' => 1750000,
                'quota' => 30,
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->addDays(15)->toDateString(),
            ],
            [
                'code' => 'TRN-K3RS',
                'name' => 'Pelatihan K3RS & Tanggap Darurat',
                'fee' => 1250000,
                'quota' => 40,
                'start_date' => now()->subDays(2)->toDateString(),
                'end_date' => now()->addDays(20)->toDateString(),
            ],
            [
                'code' => 'TRN-MUTU',
                'name' => 'Manajemen Mutu & Keselamatan Pasien',
                'fee' => 1500000,
                'quota' => 35,
                'start_date' => now()->subDays(30)->toDateString(),
                'end_date' => now()->subDays(1)->toDateString(),
            ],
            [
                'code' => 'TRN-PPI',
                'name' => 'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
                'fee' => 950000,
                'quota' => 45,
                'start_date' => now()->addDays(7)->toDateString(),
                'end_date' => now()->addDays(25)->toDateString(),
            ],
        ];

        $pelatihanIds = [];
        foreach ($catalog as $item) {
            $model = Pelatihan::updateOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'fee' => $item['fee'],
                    'quota' => $item['quota'],
                    'start_date' => $item['start_date'],
                    'end_date' => $item['end_date'],
                    'is_active' => true,
                ]
            );
            $pelatihanIds[$item['name']] = $model->id;
        }

        $rows = [
            ['code' => 'PLT-2026-0210', 'training_name' => 'BTCLS (Basic Trauma Cardiac Life Support)', 'full_name' => 'Ns. Budi Santoso, S.Kep', 'nik' => '3509191204940002', 'institution' => 'RSUD Kalisat Jember', 'address' => 'Jl. MH Thamrin No. 45, Kalisat, Jember', 'phone' => '085231004521', 'email' => 'budi.santoso@rsudkalisat.go.id', 'payment_proof_path' => 'bukti-btcls-budi.jpg', 'payment_amount' => 1750000, 'status' => 'Terverifikasi', 'registered_at' => '2026-12-15 09:00:00'],
            ['code' => 'PLT-2026-0209', 'training_name' => 'Pelatihan K3RS & Tanggap Darurat', 'full_name' => 'dr. Siti Rahmawati, M.Kes', 'nik' => '3509215508910001', 'institution' => 'RSD dr. Soebandi Jember', 'address' => 'Jl. dr. Soebandi No. 124, Patrang, Jember', 'phone' => '081234987612', 'email' => 'siti.rahmawati@rsdsoebandi.id', 'payment_proof_path' => 'transfer-k3rs-siti.pdf', 'payment_amount' => 1250000, 'status' => 'Terverifikasi', 'registered_at' => '2026-12-15 08:30:00'],
            ['code' => 'PLT-2026-0208', 'training_name' => 'PPI Dasar (Pencegahan & Pengendalian Infeksi)', 'full_name' => 'Dewi Anggraini, A.Md.Kep', 'nik' => '3509084407960003', 'institution' => 'Puskesmas Sumbersari', 'address' => 'Jl. Letjen Panjaitan No. 18, Sumbersari, Jember', 'phone' => '081336778890', 'email' => 'dewi.anggraini@gmail.com', 'payment_proof_path' => 'kwitansi-ppi-dewi.jpg', 'payment_amount' => 950000, 'status' => 'Menunggu', 'registered_at' => '2026-12-14 14:15:00'],
            ['code' => 'PLT-2026-0207', 'training_name' => 'Manajemen Mutu & Keselamatan Pasien', 'full_name' => 'dr. Hendra Wijaya, Sp.PD', 'nik' => '3509111002850004', 'institution' => 'RSD dr. Soebandi Jember', 'address' => 'Perum Bumi Mangli Permai Blok C-12, Jember', 'phone' => '081135889900', 'email' => 'hendra.wijaya@rsdsoebandi.id', 'payment_proof_path' => 'spj-mutu-hendra.pdf', 'payment_amount' => 1500000, 'status' => 'Selesai', 'registered_at' => '2026-12-13 10:00:00'],
        ];

        foreach ($rows as $row) {
            PelatihanRegistration::updateOrCreate(
                ['code' => $row['code']],
                array_merge($row, ['pelatihan_id' => $pelatihanIds[$row['training_name']] ?? null])
            );
        }
    }

    private function seedMagang(): void
    {
        $rows = [
            [
                'code' => 'MGM-2026-0112',
                'category' => MagangRegistration::CATEGORY_MANDIRI,
                'name' => 'Dimas Aditya Pratama',
                'participant_count' => 1,
                'institution_origin' => 'Mandiri',
                'address' => 'Jl. Kalimantan No. 44, Sumbersari, Jember',
                'profession' => 'Farmasi',
                'phone' => '085231004521',
                'email' => 'dimas.aditya@gmail.com',
                'target_location' => 'Instalasi Farmasi',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
                'duration' => '31 Hari',
                'fee' => 500000,
                'photo_path' => 'foto-dimas.jpg',
                'institution_letter_path' => 'surat-dimas.pdf',
                'ktp_path' => 'ktp-dimas.jpg',
                'str_path' => 'str-dimas.pdf',
                'ijazah_path' => 'ijazah-dimas.pdf',
                'payment_proof_path' => 'bukti-dimas.jpg',
                'status' => 'Terverifikasi',
            ],
            [
                'code' => 'MGM-2026-0111',
                'category' => MagangRegistration::CATEGORY_MANDIRI,
                'name' => 'Salsaabila Putri Maharani',
                'participant_count' => 2,
                'institution_origin' => 'Mandiri',
                'address' => 'Jl. Mastrip No. 12, Jember',
                'profession' => 'Analis Kesehatan',
                'phone' => '081336778890',
                'email' => 'salsaabila.putri@gmail.com',
                'target_location' => 'Laboratorium Klinik',
                'start_date' => '2026-12-15',
                'end_date' => '2027-01-15',
                'duration' => '32 Hari',
                'fee' => 750000,
                'photo_path' => 'foto-salsa.jpg',
                'institution_letter_path' => 'surat-salsa.pdf',
                'ktp_path' => 'ktp-salsa.jpg',
                'payment_proof_path' => 'transfer-salsa.jpg',
                'status' => 'Menunggu',
            ],
            [
                'code' => 'MGT-2026-0205',
                'category' => MagangRegistration::CATEGORY_MITRA,
                'name' => 'Aulia Rahman Hakim',
                'participant_count' => 6,
                'institution_origin' => 'Universitas Jember',
                'gender' => 'Laki-laki',
                'birth_date' => '2004-08-14',
                'phone' => '082245671234',
                'email' => 'aulia.hakim@unej.ac.id',
                'target_location' => 'Institusi Mitra',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
                'duration' => '31 Hari',
                'fee' => 0,
                'photo_path' => 'foto-aulia.jpg',
                'institution_letter_path' => 'surat-unej-aulia.pdf',
                'ktp_path' => 'ktp-aulia.jpg',
                'status' => 'Sedang dalam Proses',
            ],
            [
                'code' => 'MGT-2026-0204',
                'category' => MagangRegistration::CATEGORY_MITRA,
                'name' => 'Nabila Azzahra',
                'participant_count' => 4,
                'institution_origin' => 'Poltekkes Kemenkes Surabaya',
                'gender' => 'Perempuan',
                'birth_date' => '2005-03-22',
                'phone' => '081234987612',
                'email' => 'nabila.azzahra@poltekkes.ac.id',
                'target_location' => 'Institusi Mitra',
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-30',
                'duration' => '30 Hari',
                'fee' => 0,
                'photo_path' => 'foto-nabila.jpg',
                'institution_letter_path' => 'surat-poltekkes-nabila.pdf',
                'ktp_path' => 'ktp-nabila.jpg',
                'str_path' => 'str-nabila.pdf',
                'status' => 'Selesai',
            ],
        ];

        foreach ($rows as $row) {
            MagangRegistration::updateOrCreate(['code' => $row['code']], $row);
        }
    }

    private function seedPenelitian(): void
    {
        $rows = [
            ['code' => 'PNL-2026-0142', 'name' => 'dr. Siti Rahmawati', 'phone' => '081234987612', 'email' => 'siti.rahmawati@rsdsoebandi.id', 'institution_origin' => 'RSD dr. Soebandi Jember', 'institution_type' => 'Internal Rumah Sakit', 'research_type' => 'Kuantitatif', 'profession' => 'Staf Medis / Dokter', 'education_level' => null, 'research_title' => 'Evaluasi Kepatuhan Protokol Sepsis pada Pasien IGD RSD dr. Soebandi Jember', 'data_collection' => 'Penelitian', 'satisfaction_score' => 3, 'social_proof_path' => 'follow-ig-siti.jpg', 'payment_proof_path' => 'bukti-bayar-siti.pdf', 'payment_amount' => 350000, 'status' => 'Terverifikasi', 'registered_at' => '2026-12-15 09:30:00'],
            ['code' => 'PNL-2026-0141', 'name' => 'Rizky Pratama Putra', 'phone' => '082245671234', 'email' => 'rizky.pratama@unej.ac.id', 'institution_origin' => 'Universitas Jember', 'institution_type' => 'Akademisi', 'research_type' => 'Kuantitatif', 'profession' => 'Mahasiswa', 'education_level' => 'Mahasiswa S1', 'research_title' => 'Hubungan Beban Kerja Perawat dengan Keselamatan Pasien di Ruang Rawat Inap', 'data_collection' => 'Studi Pendahuluan', 'satisfaction_score' => 3, 'social_proof_path' => 'sosmed-rizky.png', 'payment_proof_path' => 'transfer-rizky.jpg', 'payment_amount' => 250000, 'status' => 'Menunggu', 'registered_at' => '2026-12-15 08:00:00'],
            ['code' => 'PNL-2026-0140', 'name' => 'Ns. Dewi Anggraini, M.Kep', 'phone' => '081336778890', 'email' => 'dewi.anggraini@poltekkes-malang.ac.id', 'institution_origin' => 'Poltekkes Kemenkes Malang', 'institution_type' => 'Akademisi', 'research_type' => 'Kualitatif', 'profession' => 'Dosen', 'education_level' => null, 'research_title' => 'Eksplorasi Pengalaman Perawat Primer dalam Implementasi Asuhan Keperawatan Terintegrasi', 'data_collection' => 'Penelitian', 'satisfaction_score' => 2, 'social_proof_path' => 'follow-dewi.jpg', 'payment_proof_path' => 'kwitansi-dewi.pdf', 'payment_amount' => 400000, 'status' => 'Sedang dalam Proses', 'registered_at' => '2026-12-14 11:20:00'],
            ['code' => 'PNL-2026-0139', 'name' => 'Bagus Setiawan, S.KM', 'phone' => '085648772200', 'email' => 'bagus.setiawan@jemberkab.go.id', 'institution_origin' => 'Dinas Kesehatan Kab. Jember', 'institution_type' => 'OPD', 'research_type' => 'Kuantitatif', 'profession' => 'Nakes Lain', 'education_level' => null, 'research_title' => 'Surveilans Infeksi Nosokomial dan Efektivitas Program PPI di Rumah Sakit Rujukan', 'data_collection' => 'Penelitian', 'satisfaction_score' => 3, 'social_proof_path' => 'follow-bagus.png', 'payment_proof_path' => 'bukti-bagus.pdf', 'payment_amount' => 300000, 'status' => 'Selesai', 'registered_at' => '2026-12-14 09:10:00'],
        ];

        foreach ($rows as $row) {
            PenelitianRegistration::updateOrCreate(['code' => $row['code']], $row);
        }
    }

    private function seedPendidikan(): void
    {
        $mitras = [
            ['institution_name' => 'Fakultas Kedokteran Universitas Jember', 'student_count' => 185, 'quota' => 220, 'active_period' => 'Des 2026', 'revenue_amount' => 145000000],
            ['institution_name' => 'Fakultas Keperawatan Universitas Jember', 'student_count' => 160, 'quota' => 190, 'active_period' => 'Des 2026', 'revenue_amount' => 95000000],
            ['institution_name' => 'Universitas dr. Soebandi Jember', 'student_count' => 175, 'quota' => 200, 'active_period' => 'Des 2026', 'revenue_amount' => 82000000],
            ['institution_name' => 'Poltekkes Kemenkes Malang', 'student_count' => 120, 'quota' => 150, 'active_period' => 'Des 2026', 'revenue_amount' => 48000000],
        ];

        foreach ($mitras as $mitra) {
            PendidikanMitra::updateOrCreate(
                ['institution_name' => $mitra['institution_name']],
                array_merge($mitra, ['is_active' => true])
            );
        }
    }
}
