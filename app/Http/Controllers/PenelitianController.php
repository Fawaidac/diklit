<?php

namespace App\Http\Controllers;

use App\Models\FormQuestion;
use App\Models\PenelitianRegistration;
use App\Support\DiklitFormDefaults;
use App\Support\RegistrationStatus;
use Illuminate\Contracts\View\View;
use Throwable;

class PenelitianController extends Controller
{
    /**
     * Display the research registration question builder page.
     */
    public function pendaftaran(): View
    {
        $questions = DiklitFormDefaults::resolveQuestions(FormQuestion::MODULE_PENELITIAN);

        return view('penelitian.pendaftaran', [
            'module' => FormQuestion::MODULE_PENELITIAN,
            'moduleName' => 'Penelitian',
            'moduleIcon' => 'science',
            'storageKey' => 'diklit_penelitian_questions_v2',
            'dataRoute' => route('penelitian.data'),
            'publicFormUrl' => route('public.penelitian.form'),
            'syncUrl' => route('form-builder.sync', FormQuestion::MODULE_PENELITIAN),
            'questions' => $questions,
        ]);
    }

    /**
     * Display the research participants data table with search and filters.
     */
    public function data(): View
    {
        $participants = $this->loadParticipantsFromDatabase() ?? [
            [
                'id' => null,
                'code' => 'PNL-2026-0142',
                'name' => 'dr. Siti Rahmawati',
                'phone' => '081234987612',
                'email' => 'siti.rahmawati@rsdsoebandi.id',
                'institution_origin' => 'RSD dr. Soebandi Jember',
                'institution_type' => 'Internal Rumah Sakit',
                'research_type' => 'Kuantitatif',
                'profession' => 'Staf Medis / Dokter',
                'education_level' => null,
                'research_title' => 'Evaluasi Kepatuhan Protokol Sepsis pada Pasien IGD RSD dr. Soebandi Jember',
                'data_collection' => 'Penelitian',
                'satisfaction_score' => 3,
                'social_proof_file' => 'follow-ig-siti.jpg',
                'social_proof_url' => null,
                'payment_proof_file' => 'bukti-bayar-siti.pdf',
                'payment_proof_url' => null,
                'registered_at' => '15 Des 2026',
                'status' => 'Terverifikasi',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'PNL-2026-0141',
                'name' => 'Rizky Pratama Putra',
                'phone' => '082245671234',
                'email' => 'rizky.pratama@unej.ac.id',
                'institution_origin' => 'Universitas Jember',
                'institution_type' => 'Akademisi',
                'research_type' => 'Kuantitatif',
                'profession' => 'Mahasiswa',
                'education_level' => 'Mahasiswa S1',
                'research_title' => 'Hubungan Beban Kerja Perawat dengan Keselamatan Pasien di Ruang Rawat Inap',
                'data_collection' => 'Studi Pendahuluan',
                'satisfaction_score' => 3,
                'social_proof_file' => 'sosmed-rizky.png',
                'social_proof_url' => null,
                'payment_proof_file' => 'transfer-rizky.jpg',
                'payment_proof_url' => null,
                'registered_at' => '15 Des 2026',
                'status' => 'Menunggu',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'PNL-2026-0140',
                'name' => 'Ns. Dewi Anggraini, M.Kep',
                'phone' => '081336778890',
                'email' => 'dewi.anggraini@poltekkes-malang.ac.id',
                'institution_origin' => 'Poltekkes Kemenkes Malang',
                'institution_type' => 'Akademisi',
                'research_type' => 'Kualitatif',
                'profession' => 'Dosen',
                'education_level' => null,
                'research_title' => 'Eksplorasi Pengalaman Perawat Primer dalam Implementasi Asuhan Keperawatan Terintegrasi',
                'data_collection' => 'Penelitian',
                'satisfaction_score' => 2,
                'social_proof_file' => 'follow-dewi.jpg',
                'social_proof_url' => null,
                'payment_proof_file' => 'kwitansi-dewi.pdf',
                'payment_proof_url' => null,
                'registered_at' => '14 Des 2026',
                'status' => 'Sedang dalam Proses',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'PNL-2026-0139',
                'name' => 'Bagus Setiawan, S.KM',
                'phone' => '085648772200',
                'email' => 'bagus.setiawan@jemberkab.go.id',
                'institution_origin' => 'Dinas Kesehatan Kab. Jember',
                'institution_type' => 'OPD',
                'research_type' => 'Kuantitatif',
                'profession' => 'Nakes Lain',
                'education_level' => null,
                'research_title' => 'Surveilans Infeksi Nosokomial dan Efektivitas Program PPI di Rumah Sakit Rujukan',
                'data_collection' => 'Penelitian',
                'satisfaction_score' => 3,
                'social_proof_file' => 'follow-bagus.png',
                'social_proof_url' => null,
                'payment_proof_file' => 'bukti-bagus.pdf',
                'payment_proof_url' => null,
                'registered_at' => '14 Des 2026',
                'status' => 'Selesai',
                'status_note' => '',
            ],
        ];

        $institutionTypes = ['Akademisi', 'OPD', 'LSM/NGO', 'Internal Rumah Sakit'];
        $researchTypes = ['Kuantitatif', 'Kualitatif'];
        $dataCollections = ['Studi Pendahuluan', 'Penelitian'];
        $statuses = RegistrationStatus::all();

        return view('penelitian.data', compact(
            'participants',
            'institutionTypes',
            'researchTypes',
            'dataCollections',
            'statuses'
        ));
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    private function loadParticipantsFromDatabase(): ?array
    {
        try {
            $rows = PenelitianRegistration::query()->latest('registered_at')->get();

            return $rows->isNotEmpty()
                ? $rows->map(fn (PenelitianRegistration $r) => $r->toTableArray())->all()
                : null;
        } catch (Throwable) {
            return null;
        }
    }
}
