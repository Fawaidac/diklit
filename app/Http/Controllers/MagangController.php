<?php

namespace App\Http\Controllers;

use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Support\DiklitFormDefaults;
use App\Support\RegistrationStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Throwable;

class MagangController extends Controller
{
    /**
     * Display the internship registration question builder page (Mandiri / Mitra tabs).
     */
    public function pendaftaran(Request $request): View
    {
        $activeTab = $this->resolveTab($request);
        $isMitra = $activeTab === MagangRegistration::CATEGORY_MITRA;
        $module = $isMitra ? FormQuestion::MODULE_MAGANG_MITRA : FormQuestion::MODULE_MAGANG_MANDIRI;
        $questions = DiklitFormDefaults::resolveQuestions($module);

        return view('magang.pendaftaran', [
            'activeTab' => $activeTab,
            'module' => $module,
            'moduleName' => $isMitra ? 'Magang Mitra' : 'Magang Mandiri',
            'moduleIcon' => $isMitra ? 'handshake' : 'person_add',
            'storageKey' => $isMitra ? 'diklit_magang_mitra_questions_v1' : 'diklit_magang_mandiri_questions_v1',
            'dataRoute' => route('magang.data', ['tab' => $activeTab]),
            'publicFormUrl' => $isMitra ? route('public.magang_mitra.form') : route('public.magang_mandiri.form'),
            'syncUrl' => route('form-builder.sync', $module),
            'questions' => $questions,
        ]);
    }

    /**
     * Display the internship participants data table with Mandiri / Mitra tabs.
     */
    public function data(Request $request): View
    {
        $activeTab = $this->resolveTab($request);
        $isMitra = $activeTab === MagangRegistration::CATEGORY_MITRA;

        $mandiriCount = $this->countByCategory(MagangRegistration::CATEGORY_MANDIRI);
        $mitraCount = $this->countByCategory(MagangRegistration::CATEGORY_MITRA);

        $participants = $this->loadParticipantsFromDatabase($activeTab)
            ?? ($isMitra ? $this->defaultMitraSamples() : $this->defaultMandiriSamples());

        $locations = [
            'IGD & Intensif',
            'Rawat Inap',
            'Laboratorium Klinik',
            'Instalasi Farmasi',
            'Rekam Medis & PDE',
            'Manajemen & Administrasi RS',
        ];
        $institutions = collect($participants)
            ->pluck('institution_origin')
            ->filter(fn (string $v): bool => $v !== '' && $v !== '-')
            ->unique()
            ->values()
            ->all();
        $statuses = RegistrationStatus::all();

        return view('magang.data', compact(
            'activeTab',
            'isMitra',
            'mandiriCount',
            'mitraCount',
            'participants',
            'locations',
            'institutions',
            'statuses'
        ));
    }

    private function resolveTab(Request $request): string
    {
        $tab = (string) $request->query('tab', MagangRegistration::CATEGORY_MANDIRI);

        return $tab === MagangRegistration::CATEGORY_MITRA
            ? MagangRegistration::CATEGORY_MITRA
            : MagangRegistration::CATEGORY_MANDIRI;
    }

    private function countByCategory(string $category): int
    {
        try {
            $count = MagangRegistration::query()->where('category', $category)->count();

            return $count > 0 ? $count : ($this->hasAnyDatabaseRows() ? 0 : 2);
        } catch (Throwable) {
            return 2;
        }
    }

    private function hasAnyDatabaseRows(): bool
    {
        try {
            return MagangRegistration::query()->exists();
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    private function loadParticipantsFromDatabase(string $category): ?array
    {
        try {
            if (! MagangRegistration::query()->exists()) {
                return null;
            }

            return MagangRegistration::query()
                ->where('category', $category)
                ->latest('id')
                ->get()
                ->map(fn (MagangRegistration $r) => $r->toTableArray())
                ->all();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function defaultMandiriSamples(): array
    {
        return [
            [
                'id' => null,
                'code' => 'MGM-2026-0112',
                'category' => 'mandiri',
                'name' => 'Dimas Aditya Pratama',
                'participant_count' => 1,
                'institution_origin' => 'Mandiri',
                'address' => 'Jl. Kalimantan No. 44, Sumbersari, Jember',
                'profession' => 'Farmasi',
                'phone' => '085231004521',
                'email' => 'dimas.aditya@gmail.com',
                'gender' => '',
                'birth_date' => '-',
                'target_location' => 'Instalasi Farmasi',
                'start_date' => '01 Des 2026',
                'end_date' => '31 Des 2026',
                'duration' => '31 Hari',
                'fee' => 500000,
                'notes' => '',
                'photo_file' => 'foto-dimas.jpg',
                'photo_url' => null,
                'institution_letter_file' => 'surat-permohonan-dimas.pdf',
                'institution_letter_url' => null,
                'ktp_file' => 'ktp-dimas.jpg',
                'ktp_url' => null,
                'str_file' => 'str-dimas.pdf',
                'str_url' => null,
                'ijazah_file' => 'ijazah-dimas.pdf',
                'ijazah_url' => null,
                'payment_proof_file' => 'bukti-bayar-dimas.jpg',
                'payment_proof_url' => null,
                'status' => 'Terverifikasi',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'MGM-2026-0110',
                'category' => 'mandiri',
                'name' => 'Salsaabila Putri Maharani',
                'participant_count' => 2,
                'institution_origin' => 'Mandiri',
                'address' => 'Jl. Mastrip No. 12, Jember',
                'profession' => 'Analis Kesehatan',
                'phone' => '081336778890',
                'email' => 'salsaabila.putri@gmail.com',
                'gender' => '',
                'birth_date' => '-',
                'target_location' => 'Laboratorium Klinik',
                'start_date' => '15 Des 2026',
                'end_date' => '15 Jan 2027',
                'duration' => '32 Hari',
                'fee' => 750000,
                'notes' => '',
                'photo_file' => 'foto-salsa.jpg',
                'photo_url' => null,
                'institution_letter_file' => 'surat-salsa.pdf',
                'institution_letter_url' => null,
                'ktp_file' => 'ktp-salsa.jpg',
                'ktp_url' => null,
                'str_file' => '',
                'str_url' => null,
                'ijazah_file' => 'ijazah-salsa.pdf',
                'ijazah_url' => null,
                'payment_proof_file' => 'transfer-salsa.jpg',
                'payment_proof_url' => null,
                'status' => 'Menunggu',
                'status_note' => '',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function defaultMitraSamples(): array
    {
        return [
            [
                'id' => null,
                'code' => 'MGT-2026-0205',
                'category' => 'mitra',
                'name' => 'Aulia Rahman Hakim',
                'participant_count' => 6,
                'institution_origin' => 'Universitas Jember',
                'address' => '',
                'profession' => '',
                'phone' => '082245671234',
                'email' => 'aulia.hakim@unej.ac.id',
                'gender' => 'Laki-laki',
                'birth_date' => '14 Agu 2004',
                'target_location' => 'Institusi Mitra',
                'start_date' => '01 Des 2026',
                'end_date' => '31 Des 2026',
                'duration' => '31 Hari',
                'fee' => 0,
                'notes' => '',
                'photo_file' => 'foto-aulia.jpg',
                'photo_url' => null,
                'institution_letter_file' => 'surat-unej-aulia.pdf',
                'institution_letter_url' => null,
                'ktp_file' => 'ktp-aulia.jpg',
                'ktp_url' => null,
                'str_file' => '',
                'str_url' => null,
                'ijazah_file' => '',
                'ijazah_url' => null,
                'payment_proof_file' => '',
                'payment_proof_url' => null,
                'status' => 'Sedang dalam Proses',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'MGT-2026-0204',
                'category' => 'mitra',
                'name' => 'Nabila Azzahra',
                'participant_count' => 4,
                'institution_origin' => 'Poltekkes Kemenkes Surabaya',
                'address' => '',
                'profession' => '',
                'phone' => '081234987612',
                'email' => 'nabila.azzahra@poltekkes.ac.id',
                'gender' => 'Perempuan',
                'birth_date' => '22 Mar 2005',
                'target_location' => 'Institusi Mitra',
                'start_date' => '01 Nov 2026',
                'end_date' => '30 Nov 2026',
                'duration' => '30 Hari',
                'fee' => 0,
                'notes' => '',
                'photo_file' => 'foto-nabila.jpg',
                'photo_url' => null,
                'institution_letter_file' => 'surat-poltekkes-nabila.pdf',
                'institution_letter_url' => null,
                'ktp_file' => 'ktp-nabila.jpg',
                'ktp_url' => null,
                'str_file' => 'str-nabila.pdf',
                'str_url' => null,
                'ijazah_file' => '',
                'ijazah_url' => null,
                'payment_proof_file' => '',
                'payment_proof_url' => null,
                'status' => 'Selesai',
                'status_note' => '',
            ],
        ];
    }
}
