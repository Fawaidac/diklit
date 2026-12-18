<?php

namespace App\Http\Controllers;

use App\Models\FormQuestion;
use App\Models\Pelatihan;
use App\Models\PelatihanRegistration;
use App\Support\DiklitFormDefaults;
use App\Support\RegistrationStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class PelatihanController extends Controller
{
    /**
     * Display the training registration question builder page.
     */
    public function pendaftaran(): View
    {
        $questions = DiklitFormDefaults::resolveQuestions(FormQuestion::MODULE_PELATIHAN);
        $programs = $this->loadProgramsForBuilder();

        return view('pelatihan.pendaftaran', [
            'module' => FormQuestion::MODULE_PELATIHAN,
            'moduleName' => 'Pelatihan',
            'moduleIcon' => 'model_training',
            'storageKey' => 'diklit_pelatihan_questions_v4',
            'dataRoute' => route('pelatihan.data'),
            'publicFormUrl' => route('public.pelatihan.form'),
            'syncUrl' => route('form-builder.sync', FormQuestion::MODULE_PELATIHAN),
            'questions' => $questions,
            'programs' => $programs,
        ]);
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'fee' => ['nullable', 'integer', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        try {
            Pelatihan::create([
                'code' => 'TRN-' . strtoupper(Str::random(5)),
                'name' => $validated['name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'fee' => (int) ($validated['fee'] ?? 0),
                'quota' => (int) ($validated['quota'] ?? 30),
                'is_active' => $request->boolean('is_active', true),
            ]);
        } catch (QueryException) {
            return back()->withErrors(['program' => 'Database belum terhubung atau tabel pelatihans belum dimigrasi.']);
        }

        return redirect()
            ->route('pelatihan.pendaftaran')
            ->with('program_notice', 'Program pelatihan "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function updateProgram(Request $request, Pelatihan $pelatihan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'fee' => ['nullable', 'integer', 'min:0'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        $pelatihan->update([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'fee' => (int) ($validated['fee'] ?? 0),
            'quota' => (int) ($validated['quota'] ?? 30),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('pelatihan.pendaftaran')
            ->with('program_notice', 'Periode pelatihan "' . $pelatihan->name . '" berhasil diperbarui.');
    }

    public function destroyProgram(Pelatihan $pelatihan): RedirectResponse
    {
        $name = $pelatihan->name;
        $pelatihan->delete();

        return redirect()
            ->route('pelatihan.pendaftaran')
            ->with('program_notice', 'Program pelatihan "' . $name . '" dihapus.');
    }

    /**
     * Display the training participants data table with search and filters.
     */
    public function data(): View
    {
        $participants = $this->loadParticipantsFromDatabase() ?? [
            [
                'id' => null,
                'code' => 'PLT-2026-0210',
                'training_name' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'name' => 'Ns. Budi Santoso, S.Kep',
                'nik' => '3509191204940002',
                'institution' => 'RSUD Kalisat Jember',
                'address' => 'Jl. MH Thamrin No. 45, Kalisat, Jember',
                'phone' => '085231004521',
                'email' => 'budi.santoso@rsudkalisat.go.id',
                'payment_proof_file' => 'bukti-btcls-budi.jpg',
                'payment_proof_url' => null,
                'payment_amount' => 1750000,
                'registered_at' => '15 Des 2026',
                'status' => 'Terverifikasi',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'PLT-2026-0209',
                'training_name' => 'Pelatihan K3RS & Tanggap Darurat',
                'name' => 'dr. Siti Rahmawati, M.Kes',
                'nik' => '3509215508910001',
                'institution' => 'RSD dr. Soebandi Jember',
                'address' => 'Jl. dr. Soebandi No. 124, Patrang, Jember',
                'phone' => '081234987612',
                'email' => 'siti.rahmawati@rsdsoebandi.id',
                'payment_proof_file' => 'transfer-k3rs-siti.pdf',
                'payment_proof_url' => null,
                'payment_amount' => 1250000,
                'registered_at' => '15 Des 2026',
                'status' => 'Sedang dalam Proses',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'PLT-2026-0208',
                'training_name' => 'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
                'name' => 'Dewi Anggraini, A.Md.Kep',
                'nik' => '3509084407960003',
                'institution' => 'Puskesmas Sumbersari',
                'address' => 'Jl. Letjen Panjaitan No. 18, Sumbersari, Jember',
                'phone' => '081336778890',
                'email' => 'dewi.anggraini@gmail.com',
                'payment_proof_file' => 'kwitansi-ppi-dewi.jpg',
                'payment_proof_url' => null,
                'payment_amount' => 950000,
                'registered_at' => '14 Des 2026',
                'status' => 'Menunggu',
                'status_note' => '',
            ],
            [
                'id' => null,
                'code' => 'PLT-2026-0207',
                'training_name' => 'Manajemen Mutu & Keselamatan Pasien',
                'name' => 'dr. Hendra Wijaya, Sp.PD',
                'nik' => '3509111002850004',
                'institution' => 'RSD dr. Soebandi Jember',
                'address' => 'Perum Bumi Mangli Permai Blok C-12, Jember',
                'phone' => '081135889900',
                'email' => 'hendra.wijaya@rsdsoebandi.id',
                'payment_proof_file' => 'spj-mutu-hendra.pdf',
                'payment_proof_url' => null,
                'payment_amount' => 1500000,
                'registered_at' => '13 Des 2026',
                'status' => 'Selesai',
                'status_note' => '',
            ],
        ];

        $trainings = $this->loadTrainingsFromDatabase() ?? [
            'BTCLS (Basic Trauma Cardiac Life Support)',
            'Pelatihan K3RS & Tanggap Darurat',
            'Manajemen Mutu & Keselamatan Pasien',
            'PPI Dasar (Pencegahan & Pengendalian Infeksi)',
        ];
        $statuses = RegistrationStatus::all();

        return view('pelatihan.data', compact('participants', 'trainings', 'statuses'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadProgramsForBuilder(): array
    {
        try {
            $rows = Pelatihan::query()->orderBy('start_date')->orderBy('name')->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(fn (Pelatihan $p) => [
                    'id' => $p->id,
                    'code' => $p->code,
                    'name' => $p->name,
                    'start_date' => $p->start_date?->toDateString(),
                    'end_date' => $p->end_date?->toDateString(),
                    'start_label' => $p->start_date?->translatedFormat('d M Y') ?? '-',
                    'end_label' => $p->end_date?->translatedFormat('d M Y') ?? '-',
                    'fee' => $p->fee,
                    'quota' => $p->quota,
                    'is_active' => $p->is_active,
                    'status' => $p->periodStatus(),
                    'persisted' => true,
                ])->all();
            }
        } catch (Throwable) {
            // Fallback when database is unavailable
        }

        return [
            [
                'id' => null,
                'code' => 'TRN-BTCLS',
                'name' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->addDays(15)->toDateString(),
                'start_label' => now()->subDays(5)->translatedFormat('d M Y'),
                'end_label' => now()->addDays(15)->translatedFormat('d M Y'),
                'fee' => 1750000,
                'quota' => 30,
                'is_active' => true,
                'status' => 'Dibuka',
                'persisted' => false,
            ],
            [
                'id' => null,
                'code' => 'TRN-K3RS',
                'name' => 'Pelatihan K3RS & Tanggap Darurat',
                'start_date' => now()->subDays(2)->toDateString(),
                'end_date' => now()->addDays(20)->toDateString(),
                'start_label' => now()->subDays(2)->translatedFormat('d M Y'),
                'end_label' => now()->addDays(20)->translatedFormat('d M Y'),
                'fee' => 1250000,
                'quota' => 40,
                'is_active' => true,
                'status' => 'Dibuka',
                'persisted' => false,
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    private function loadParticipantsFromDatabase(): ?array
    {
        try {
            $rows = PelatihanRegistration::query()->latest('registered_at')->get();

            return $rows->isNotEmpty()
                ? $rows->map(fn (PelatihanRegistration $r) => $r->toTableArray())->all()
                : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<int, string>|null
     */
    private function loadTrainingsFromDatabase(): ?array
    {
        try {
            $names = Pelatihan::query()->where('is_active', true)->pluck('name')->all();

            return ! empty($names) ? $names : null;
        } catch (Throwable) {
            return null;
        }
    }
}
