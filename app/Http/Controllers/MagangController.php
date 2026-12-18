<?php

namespace App\Http\Controllers;

use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Support\DiklitFormDefaults;
use App\Support\RegistrationStatus;
use Illuminate\Contracts\View\View;
use Throwable;

class MagangController extends Controller
{
    /**
     * Display the internship registration question builder page.
     */
    public function pendaftaran(): View
    {
        $questions = DiklitFormDefaults::resolveQuestions(FormQuestion::MODULE_MAGANG);

        return view('magang.pendaftaran', [
            'module' => FormQuestion::MODULE_MAGANG,
            'moduleName' => 'Magang',
            'moduleIcon' => 'work_outline',
            'storageKey' => 'diklit_magang_questions_v3',
            'dataRoute' => route('magang.data'),
            'publicFormUrl' => route('public.magang.form'),
            'syncUrl' => route('form-builder.sync', FormQuestion::MODULE_MAGANG),
            'questions' => $questions,
        ]);
    }

    /**
     * Display the internship participants data table with search and filters.
     */
    public function data(): View
    {
        $participants = $this->loadParticipantsFromDatabase() ?? [
            [
                'id' => null,
                'code' => 'MGG-2026-0112',
                'name' => 'Aulia Rahman Hakim',
                'institution_origin' => 'Universitas Jember (Fasilkom)',
                'email' => 'aulia.hakim@unej.ac.id',
                'target_location' => 'Rekam Medis & PDE',
                'start_date' => '01 Des 2026',
                'end_date' => '31 Des 2026',
                'duration' => '1 Bulan',
                'fee' => 450000,
                'notes' => 'Magang MBKM pengembangan sistem informasi rumah sakit.',
                'status' => 'Sedang dalam Proses',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'MGG-2026-0111',
                'name' => 'Salsaabila Putri Maharani',
                'institution_origin' => 'Poltekkes Kemenkes Surabaya',
                'email' => 'salsaabila.putri@poltekkes.ac.id',
                'target_location' => 'Laboratorium Klinik',
                'start_date' => '02 Des 2026',
                'end_date' => '30 Des 2026',
                'duration' => '4 Minggu',
                'fee' => 600000,
                'notes' => 'Praktik kerja lapangan analis kesehatan semester akhir.',
                'status' => 'Terverifikasi',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'MGG-2026-0110',
                'name' => 'Dimas Aditya Pratama',
                'institution_origin' => 'Mandiri',
                'email' => 'dimas.aditya@gmail.com',
                'target_location' => 'Instalasi Farmasi',
                'start_date' => '15 Des 2026',
                'end_date' => '15 Jan 2027',
                'duration' => '1 Bulan',
                'fee' => 500000,
                'notes' => 'Lulusan D3 Farmasi persiapan sertifikasi.',
                'status' => 'Menunggu',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'MGG-2026-0109',
                'name' => 'Nabila Azzahra',
                'institution_origin' => 'Universitas dr. Soebandi',
                'email' => 'nabila.azzahra@uds.ac.id',
                'target_location' => 'IGD & Intensif',
                'start_date' => '01 Nov 2026',
                'end_date' => '30 Nov 2026',
                'duration' => '1 Bulan',
                'fee' => 750000,
                'notes' => 'Orientasi unit gawat darurat dan ICU.',
                'status' => 'Selesai',
                'status_note' => '',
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
        $statuses = RegistrationStatus::all();

        return view('magang.data', compact('participants', 'locations', 'statuses'));
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    private function loadParticipantsFromDatabase(): ?array
    {
        try {
            $rows = MagangRegistration::query()->latest('id')->get();

            return $rows->isNotEmpty()
                ? $rows->map(fn (MagangRegistration $r) => $r->toTableArray())->all()
                : null;
        } catch (Throwable) {
            return null;
        }
    }
}
