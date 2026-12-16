<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PelatihanController extends Controller
{
    /**
     * Display the training registration question builder page.
     */
    public function pendaftaran(): View
    {
        $questions = [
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
        ];

        return view('pelatihan.pendaftaran', [
            'moduleName' => 'Pelatihan',
            'moduleIcon' => 'model_training',
            'storageKey' => 'diklit_pelatihan_questions_v3',
            'dataRoute' => route('pelatihan.data'),
            'questions' => $questions,
        ]);
    }

    /**
     * Display the training participants data table with search and filters.
     */
    public function data(): View
    {
        $participants = [
            [
                'code' => 'PLT-2026-0210',
                'training_name' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'name' => 'Ns. Budi Santoso, S.Kep',
                'nik' => '3509191204940002',
                'institution' => 'RSUD Kalisat Jember',
                'address' => 'Jl. MH Thamrin No. 45, Kalisat, Jember',
                'phone' => '085231004521',
                'email' => 'budi.santoso@rsudkalisat.go.id',
                'payment_proof_file' => 'bukti-btcls-budi.jpg',
                'payment_amount' => 1750000,
                'registered_at' => '15 Des 2026',
                'status' => 'Terverifikasi',
            ],
            [
                'code' => 'PLT-2026-0209',
                'training_name' => 'Pelatihan K3RS & Tanggap Darurat',
                'name' => 'dr. Siti Rahmawati, M.Kes',
                'nik' => '3509215508910001',
                'institution' => 'RSD dr. Soebandi Jember',
                'address' => 'Jl. dr. Soebandi No. 124, Patrang, Jember',
                'phone' => '081234987612',
                'email' => 'siti.rahmawati@rsdsoebandi.id',
                'payment_proof_file' => 'transfer-k3rs-siti.pdf',
                'payment_amount' => 1250000,
                'registered_at' => '15 Des 2026',
                'status' => 'Terverifikasi',
            ],
            [
                'code' => 'PLT-2026-0208',
                'training_name' => 'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
                'name' => 'Dewi Anggraini, A.Md.Kep',
                'nik' => '3509084407960003',
                'institution' => 'Puskesmas Sumbersari',
                'address' => 'Jl. Letjen Panjaitan No. 18, Sumbersari, Jember',
                'phone' => '081336778890',
                'email' => 'dewi.anggraini@gmail.com',
                'payment_proof_file' => 'kwitansi-ppi-dewi.jpg',
                'payment_amount' => 950000,
                'registered_at' => '14 Des 2026',
                'status' => 'Menunggu',
            ],
            [
                'code' => 'PLT-2026-0207',
                'training_name' => 'Manajemen Mutu & Keselamatan Pasien',
                'name' => 'dr. Hendra Wijaya, Sp.PD',
                'nik' => '3509111002850004',
                'institution' => 'RSD dr. Soebandi Jember',
                'address' => 'Perum Bumi Mangli Permai Blok C-12, Jember',
                'phone' => '081135889900',
                'email' => 'hendra.wijaya@rsdsoebandi.id',
                'payment_proof_file' => 'spj-mutu-hendra.pdf',
                'payment_amount' => 1500000,
                'registered_at' => '13 Des 2026',
                'status' => 'Selesai',
            ],
            [
                'code' => 'PLT-2026-0206',
                'training_name' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'name' => 'Ns. Eko Prasetyo, S.Kep',
                'nik' => '3509172209930001',
                'institution' => 'RSUD Balung Jember',
                'address' => 'Jl. Rambipuji No. 19, Balung, Jember',
                'phone' => '081259883311',
                'email' => 'eko.prasetyo@rsudbalung.go.id',
                'payment_proof_file' => 'transfer-btcls-eko.jpg',
                'payment_amount' => 1750000,
                'registered_at' => '12 Des 2026',
                'status' => 'Terverifikasi',
            ],
            [
                'code' => 'PLT-2026-0205',
                'training_name' => 'Manajemen Mutu & Keselamatan Pasien',
                'name' => 'Fitria Nur Hidayah, S.Farm., Apt',
                'nik' => '3509206103950005',
                'institution' => 'RS Bina Sehat Jember',
                'address' => 'Jl. Jayanegara No. 7, Kaliwates, Jember',
                'phone' => '085749201133',
                'email' => 'fitria.hidayah@rsbinasehat.co.id',
                'payment_proof_file' => '',
                'payment_amount' => 1500000,
                'registered_at' => '11 Des 2026',
                'status' => 'Menunggu',
            ],
            [
                'code' => 'PLT-2026-0204',
                'training_name' => 'Pelatihan K3RS & Tanggap Darurat',
                'name' => 'Ahmad Fauzi, A.Md.AK',
                'nik' => '3509150506920007',
                'institution' => 'RSD dr. Soebandi Jember',
                'address' => 'Jl. Mastrip Timur No. 88, Jember',
                'phone' => '081945112233',
                'email' => 'ahmad.fauzi@rsdsoebandi.id',
                'payment_proof_file' => 'bukti-k3rs-fauzi.pdf',
                'payment_amount' => 1250000,
                'registered_at' => '10 Des 2026',
                'status' => 'Selesai',
            ],
            [
                'code' => 'PLT-2026-0203',
                'training_name' => 'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
                'name' => 'Rina Kartika Sari, S.Kep',
                'nik' => '3509064911970002',
                'institution' => 'Klinik Pratama Medika',
                'address' => 'Jl. Gajah Mada No. 112, Kaliwates, Jember',
                'phone' => '082139445566',
                'email' => 'rina.kartika@gmail.com',
                'payment_proof_file' => 'bukti-rina.jpg',
                'payment_amount' => 950000,
                'registered_at' => '09 Des 2026',
                'status' => 'Ditolak',
            ],
        ];

        $trainings = [
            'BTCLS (Basic Trauma Cardiac Life Support)',
            'Pelatihan K3RS & Tanggap Darurat',
            'Manajemen Mutu & Keselamatan Pasien',
            'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
        ];
        $statuses = ['Terverifikasi', 'Menunggu', 'Selesai', 'Ditolak'];

        return view('pelatihan.data', compact('participants', 'trainings', 'statuses'));
    }
}
