<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class MagangController extends Controller
{
    /**
     * Display the internship registration question builder page.
     */
    public function pendaftaran(): View
    {
        $questions = [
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
                'type' => 'freetext',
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
        ];

        return view('magang.pendaftaran', [
            'moduleName' => 'Magang',
            'moduleIcon' => 'work_outline',
            'storageKey' => 'diklit_magang_questions_v1',
            'dataRoute' => route('magang.data'),
            'questions' => $questions,
        ]);
    }

    /**
     * Display the internship participants data table with search and filters.
     */
    public function data(): View
    {
        $participants = [
            [
                'code' => 'MGG-2026-0112',
                'name' => 'Aulia Rahman Hakim',
                'institution_origin' => 'Universitas Jember (Fasilkom)',
                'target_location' => 'Rekam Medis & PDE',
                'start_date' => '01 Des 2026',
                'end_date' => '31 Des 2026',
                'duration' => '1 Bulan',
                'fee' => 450000,
                'notes' => 'Magang MBKM pengembangan sistem informasi rumah sakit.',
                'status' => 'Berjalan',
            ],
            [
                'code' => 'MGG-2026-0111',
                'name' => 'Salsaabila Putri Maharani',
                'institution_origin' => 'Poltekkes Kemenkes Surabaya',
                'target_location' => 'Laboratorium Klinik',
                'start_date' => '02 Des 2026',
                'end_date' => '30 Des 2026',
                'duration' => '4 Minggu',
                'fee' => 600000,
                'notes' => 'Praktik kerja lapangan analis kesehatan semester akhir.',
                'status' => 'Berjalan',
            ],
            [
                'code' => 'MGG-2026-0110',
                'name' => 'Dimas Aditya Pratama',
                'institution_origin' => 'Mandiri',
                'target_location' => 'Instalasi Farmasi',
                'start_date' => '15 Des 2026',
                'end_date' => '15 Jan 2027',
                'duration' => '1 Bulan',
                'fee' => 500000,
                'notes' => 'Lulusan D3 Farmasi persiapan sertifikasi.',
                'status' => 'Menunggu',
            ],
            [
                'code' => 'MGG-2026-0109',
                'name' => 'Nabila Azzahra',
                'institution_origin' => 'Universitas dr. Soebandi',
                'target_location' => 'IGD & Intensif',
                'start_date' => '01 Nov 2026',
                'end_date' => '30 Nov 2026',
                'duration' => '1 Bulan',
                'fee' => 750000,
                'notes' => 'Orientasi unit gawat darurat dan ICU.',
                'status' => 'Selesai',
            ],
            [
                'code' => 'MGG-2026-0108',
                'name' => 'Fajar Maulana Yusuf',
                'institution_origin' => 'SMK Kesehatan Jember',
                'target_location' => 'Rawat Inap',
                'start_date' => '05 Des 2026',
                'end_date' => '26 Des 2026',
                'duration' => '3 Minggu',
                'fee' => 350000,
                'notes' => 'PKL keperawatan dasar gelombang II.',
                'status' => 'Berjalan',
            ],
            [
                'code' => 'MGG-2026-0107',
                'name' => 'Tiara Kusuma Dewi',
                'institution_origin' => 'Universitas Brawijaya',
                'target_location' => 'Manajemen & Administrasi RS',
                'start_date' => '10 Jan 2027',
                'end_date' => '10 Feb 2027',
                'duration' => '1 Bulan',
                'fee' => 450000,
                'notes' => 'Magang administrasi rumah sakit dan mutu.',
                'status' => 'Menunggu',
            ],
            [
                'code' => 'MGG-2026-0106',
                'name' => 'Reza Pahlevi',
                'institution_origin' => 'Mandiri',
                'target_location' => 'Rekam Medis & PDE',
                'start_date' => '15 Okt 2026',
                'end_date' => '15 Nov 2026',
                'duration' => '1 Bulan',
                'fee' => 450000,
                'notes' => 'Dibatalkan karena jadwal bentrok.',
                'status' => 'Ditolak',
            ],
        ];

        $locations = [
            'IGD & Intensif',
            'Rawat Inap',
            'Laboratorium Klinik',
            'Instalasi Farmasi',
            'Rekam Medis & PDE',
            'Manajemen & Administrasi RS',
        ];
        $statuses = ['Berjalan', 'Menunggu', 'Selesai', 'Ditolak'];

        return view('magang.data', compact('participants', 'locations', 'statuses'));
    }
}
