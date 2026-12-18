<?php

namespace App\Http\Controllers;

use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Models\Pelatihan;
use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Support\DiklitFormDefaults;
use App\Support\ImageCompressor;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    public function show(string $module): View
    {
        $meta = $this->moduleMeta($module);
        $questions = DiklitFormDefaults::resolveQuestions($module);

        return view('public.registration', [
            'module' => $module,
            'moduleName' => $meta['name'],
            'moduleIcon' => $meta['icon'],
            'moduleDescription' => $meta['description'],
            'submitRoute' => route('public.' . $module . '.store'),
            'questions' => $questions,
        ]);
    }

    public function store(Request $request, string $module): RedirectResponse
    {
        $meta = $this->moduleMeta($module);
        $questions = DiklitFormDefaults::resolveQuestions($module);

        [$rules, $attributes] = $this->buildValidationRules($questions);
        $validated = $request->validate($rules, [
            'answers.*.max' => 'Ukuran berkas :attribute maksimal 2 MB.',
            'answers.*.mimes' => 'Format berkas :attribute tidak didukung.',
        ], $attributes);
        $answers = $validated['answers'] ?? [];

        try {
            $result = match ($module) {
                FormQuestion::MODULE_PELATIHAN => $this->storePelatihan($request, $questions, $answers),
                FormQuestion::MODULE_MAGANG => $this->storeMagang($questions, $answers),
                FormQuestion::MODULE_PENELITIAN => $this->storePenelitian($request, $questions, $answers),
                default => abort(404),
            };
        } catch (QueryException) {
            return back()
                ->withInput()
                ->withErrors(['system' => 'Database belum terhubung atau belum dimigrasi. Silakan hubungi admin Diklit.']);
        }

        return redirect()
            ->route('public.' . $module . '.form')
            ->with('registration_success', [
                'code' => $result['code'],
                'name' => $result['name'],
                'module' => $meta['name'],
            ]);
    }

    /**
     * Save admin form builder question definitions to database.
     */
    public function syncQuestions(Request $request, string $module): JsonResponse
    {
        $this->moduleMeta($module);

        $validated = $request->validate([
            'questions' => ['required', 'array'],
            'questions.*.id' => ['required', 'string', 'max:64'],
            'questions.*.label' => ['required', 'string', 'max:255'],
            'questions.*.type' => ['required', Rule::in(['freetext', 'option', 'date', 'file'])],
            'questions.*.subtype' => ['required', 'string', 'max:32'],
            'questions.*.required' => ['required', 'boolean'],
            'questions.*.locked' => ['nullable', 'boolean'],
            'questions.*.placeholder' => ['nullable', 'string', 'max:255'],
            'questions.*.options' => ['nullable', 'array'],
            'questions.*.options.*' => ['string', 'max:255'],
            'questions.*.accept' => ['nullable', 'string', 'max:255'],
            'questions.*.maxSizeMb' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $sanitizedQuestions = DiklitFormDefaults::ensureLockedEmailQuestion($module, $validated['questions']);

        try {
            DB::transaction(function () use ($module, $sanitizedQuestions) {
                $keptKeys = [];

                foreach ($sanitizedQuestions as $index => $item) {
                    $keptKeys[] = $item['id'];
                    FormQuestion::updateOrCreate(
                        ['module' => $module, 'question_key' => $item['id']],
                        [
                            'label' => $item['label'],
                            'type' => $item['type'],
                            'subtype' => $item['subtype'],
                            'is_required' => (bool) $item['required'],
                            'is_locked' => (bool) ($item['locked'] ?? false),
                            'placeholder' => $item['placeholder'] ?? null,
                            'options' => $item['options'] ?? [],
                            'accept' => $item['accept'] ?? null,
                            'max_size_mb' => $item['maxSizeMb'] ?? 2,
                            'sort_order' => $index + 1,
                        ]
                    );
                }

                FormQuestion::where('module', $module)
                    ->whereNotIn('question_key', $keptKeys)
                    ->delete();
            });
        } catch (QueryException) {
            return response()->json([
                'saved_to_db' => false,
                'message' => 'Susunan disimpan di browser (database belum terhubung).',
            ]);
        }

        return response()->json([
            'saved_to_db' => true,
            'message' => 'Susunan pertanyaan berhasil disimpan ke database.',
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function buildValidationRules(array $questions): array
    {
        $rules = ['answers' => ['nullable', 'array']];
        $attributes = [];

        foreach ($questions as $q) {
            $key = $q['id'];
            $isRequired = ! empty($q['required']);
            $reqRule = $isRequired ? 'required' : 'nullable';
            $attributes["answers.$key"] = $q['label'];

            if ($q['type'] === 'file') {
                $maxMb = min(2, max(1, (int) ($q['maxSizeMb'] ?? 2)));
                $maxKb = $maxMb * 1024;
                $mimes = $this->parseMimes($q['accept'] ?? '.jpg,.jpeg,.png,.pdf');
                $rules["answers.$key"] = array_filter([
                    $reqRule,
                    'file',
                    $mimes ? 'mimes:' . $mimes : null,
                    'max:' . $maxKb,
                ]);
            } elseif ($q['type'] === 'option') {
                $options = $q['options'] ?? [];
                $rules["answers.$key"] = array_filter([
                    $reqRule,
                    'string',
                    ! empty($options) ? Rule::in($options) : null,
                ]);
            } elseif ($q['type'] === 'date' || in_array($q['subtype'] ?? '', ['date', 'daterange'], true)) {
                if (($q['subtype'] ?? 'date') === 'daterange') {
                    $rules["answers.$key"] = [$reqRule, 'array'];
                    $rules["answers.$key.start"] = [$reqRule, 'date'];
                    $rules["answers.$key.end"] = [$reqRule, 'date', "after_or_equal:answers.$key.start"];
                    $attributes["answers.$key.start"] = $q['label'] . ' (Tanggal Mulai)';
                    $attributes["answers.$key.end"] = $q['label'] . ' (Tanggal Selesai)';
                } else {
                    $rules["answers.$key"] = [$reqRule, 'date'];
                }
            } else {
                $subtypeRule = match ($q['subtype'] ?? 'text') {
                    'email' => 'email',
                    'number' => 'numeric',
                    default => 'string',
                };
                $rules["answers.$key"] = [$reqRule, $subtypeRule];
            }
        }

        return [$rules, $attributes];
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, mixed>  $answers
     * @return array{code: string, name: string}
     */
    private function storePelatihan(Request $request, array $questions, array $answers): array
    {
        $trainingName = (string) ($answers['plt-1'] ?? $this->findAnswerByLabel($questions, $answers, 'Nama Pelatihan') ?? 'Pelatihan Diklit');
        $fullName = (string) ($answers['plt-2'] ?? $this->findAnswerByLabel($questions, $answers, 'Nama Lengkap') ?? 'Peserta');
        $nik = (string) ($answers['plt-3'] ?? $this->findAnswerByLabel($questions, $answers, 'NIK') ?? '-');
        $institution = (string) ($answers['plt-4'] ?? $this->findAnswerByLabel($questions, $answers, 'Instansi') ?? '-');
        $address = (string) ($answers['plt-5'] ?? $this->findAnswerByLabel($questions, $answers, 'Alamat') ?? '-');
        $phone = (string) ($answers['plt-6'] ?? $this->findAnswerByLabel($questions, $answers, 'Hand Phone') ?? '-');
        $email = (string) ($answers['plt-7'] ?? $this->findAnswerByLabel($questions, $answers, 'Email') ?? '-');
        $amount = (int) preg_replace('/\D/', '', (string) ($answers['plt-9'] ?? $this->findAnswerByLabel($questions, $answers, 'Nominal') ?? '0'));

        $proofPath = $this->storeUploadedAnswer($request, 'answers.plt-8', 'pelatihan');
        $pelatihan = Pelatihan::where('name', $trainingName)->first();
        $code = $this->generateCode('PLT');

        PelatihanRegistration::create([
            'code' => $code,
            'pelatihan_id' => $pelatihan?->id,
            'training_name' => $trainingName,
            'full_name' => $fullName,
            'nik' => $nik,
            'institution' => $institution,
            'address' => $address,
            'phone' => $phone,
            'email' => $email,
            'payment_proof_path' => $proofPath,
            'payment_amount' => $amount,
            'extra_answers' => $this->collectExtraAnswers($request, $questions, $answers, ['plt-1', 'plt-2', 'plt-3', 'plt-4', 'plt-5', 'plt-6', 'plt-7', 'plt-8', 'plt-9'], 'pelatihan'),
            'status' => 'Menunggu',
            'registered_at' => now(),
        ]);

        return ['code' => $code, 'name' => $fullName];
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, mixed>  $answers
     * @return array{code: string, name: string}
     */
    private function storeMagang(array $questions, array $answers): array
    {
        $name = (string) ($answers['mg-1'] ?? $this->findAnswerByLabel($questions, $answers, 'Nama') ?? 'Peserta');
        $institutionOrigin = (string) ($answers['mg-2'] ?? $this->findAnswerByLabel($questions, $answers, 'Instansi') ?? '-');
        $email = (string) ($answers['mg-email'] ?? $this->findAnswerByLabel($questions, $answers, 'Email') ?? '');
        $targetLocation = (string) ($answers['mg-3'] ?? $this->findAnswerByLabel($questions, $answers, 'Lokasi') ?? '-');
        $dateRange = is_array($answers['mg-4'] ?? null) ? $answers['mg-4'] : [];
        $startDate = ! empty($dateRange['start']) ? Carbon::parse($dateRange['start'])->toDateString() : now()->toDateString();
        $endDate = ! empty($dateRange['end']) ? Carbon::parse($dateRange['end'])->toDateString() : now()->addMonth()->toDateString();
        $duration = (string) ($answers['mg-5'] ?? $this->findAnswerByLabel($questions, $answers, 'Lama') ?? '-');
        $fee = (int) preg_replace('/\D/', '', (string) ($answers['mg-6'] ?? $this->findAnswerByLabel($questions, $answers, 'Biaya') ?? '0'));
        $notes = (string) ($answers['mg-7'] ?? $this->findAnswerByLabel($questions, $answers, 'Keterangan') ?? '');

        $code = $this->generateCode('MGG');

        MagangRegistration::create([
            'code' => $code,
            'name' => $name,
            'institution_origin' => $institutionOrigin,
            'email' => $email,
            'target_location' => $targetLocation,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration' => $duration,
            'fee' => $fee,
            'notes' => $notes !== '' ? $notes : null,
            'extra_answers' => $this->collectExtraAnswers(request(), $questions, $answers, ['mg-1', 'mg-2', 'mg-email', 'mg-3', 'mg-4', 'mg-5', 'mg-6', 'mg-7'], 'magang'),
            'status' => 'Menunggu',
        ]);

        return ['code' => $code, 'name' => $name];
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, mixed>  $answers
     * @return array{code: string, name: string}
     */
    private function storePenelitian(Request $request, array $questions, array $answers): array
    {
        $name = (string) ($answers['pnl-1'] ?? $this->findAnswerByLabel($questions, $answers, 'Nama') ?? 'Peneliti');
        $phone = (string) ($answers['pnl-2'] ?? $this->findAnswerByLabel($questions, $answers, 'Nomor HP') ?? '-');
        $email = (string) ($answers['pnl-email'] ?? $this->findAnswerByLabel($questions, $answers, 'Email') ?? '');
        $instOrigin = (string) ($answers['pnl-3'] ?? $this->findAnswerByLabel($questions, $answers, 'Asal Institusi') ?? '-');
        $instType = (string) ($answers['pnl-4'] ?? $this->findAnswerByLabel($questions, $answers, 'Institusi Peneliti') ?? 'Akademisi');
        $resType = (string) ($answers['pnl-5'] ?? $this->findAnswerByLabel($questions, $answers, 'Jenis Penelitian') ?? 'Kuantitatif');
        $profession = (string) ($answers['pnl-6'] ?? $this->findAnswerByLabel($questions, $answers, 'Profesi') ?? 'Mahasiswa');
        $eduLevel = $answers['pnl-7'] ?? null;
        $title = (string) ($answers['pnl-8'] ?? $this->findAnswerByLabel($questions, $answers, 'Judul') ?? '-');
        $dataCol = (string) ($answers['pnl-9'] ?? $this->findAnswerByLabel($questions, $answers, 'Pengambilan') ?? 'Penelitian');
        $score = (int) ($answers['pnl-10'] ?? 3);

        $socialPath = $this->storeUploadedAnswer($request, 'answers.pnl-11', 'penelitian');
        $paymentPath = $this->storeUploadedAnswer($request, 'answers.pnl-12', 'penelitian');
        $code = $this->generateCode('PNL');

        PenelitianRegistration::create([
            'code' => $code,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'institution_origin' => $instOrigin,
            'institution_type' => $instType,
            'research_type' => $resType,
            'profession' => $profession,
            'education_level' => $eduLevel ?: null,
            'research_title' => $title,
            'data_collection' => $dataCol,
            'satisfaction_score' => max(1, min(3, $score)),
            'social_proof_path' => $socialPath,
            'payment_proof_path' => $paymentPath,
            'payment_amount' => 0,
            'extra_answers' => $this->collectExtraAnswers($request, $questions, $answers, ['pnl-1', 'pnl-2', 'pnl-email', 'pnl-3', 'pnl-4', 'pnl-5', 'pnl-6', 'pnl-7', 'pnl-8', 'pnl-9', 'pnl-10', 'pnl-11', 'pnl-12'], 'penelitian'),
            'status' => 'Menunggu',
            'registered_at' => now(),
        ]);

        return ['code' => $code, 'name' => $name];
    }

    private function storeUploadedAnswer(Request $request, string $field, string $module): ?string
    {
        $file = $request->file($field);

        if (! $file instanceof UploadedFile) {
            return null;
        }

        return ImageCompressor::store($file, 'registrations/' . $module, 'public');
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, mixed>  $answers
     * @param  array<int, string>  $coreKeys
     * @return array<string, mixed>|null
     */
    private function collectExtraAnswers(Request $request, array $questions, array $answers, array $coreKeys, string $module): ?array
    {
        $extras = [];

        foreach ($questions as $q) {
            $key = $q['id'];
            if (in_array($key, $coreKeys, true)) {
                continue;
            }

            if ($q['type'] === 'file') {
                $extras[$q['label']] = $this->storeUploadedAnswer($request, "answers.$key", $module);
            } elseif (array_key_exists($key, $answers)) {
                $extras[$q['label']] = $answers[$key];
            }
        }

        return ! empty($extras) ? $extras : null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, mixed>  $answers
     */
    private function findAnswerByLabel(array $questions, array $answers, string $needle): mixed
    {
        foreach ($questions as $q) {
            if (str_contains(mb_strtolower((string) $q['label']), mb_strtolower($needle))) {
                return $answers[$q['id']] ?? null;
            }
        }

        return null;
    }

    private function parseMimes(string $accept): string
    {
        $exts = array_filter(array_map(
            fn (string $part) => ltrim(trim(mb_strtolower($part)), '.'),
            explode(',', $accept)
        ));

        return implode(',', $exts);
    }

    private function generateCode(string $prefix): string
    {
        return $prefix . '-' . now()->format('Y') . '-' . strtoupper(Str::random(4));
    }

    /**
     * @return array{name: string, icon: string, description: string}
     */
    private function moduleMeta(string $module): array
    {
        return match ($module) {
            FormQuestion::MODULE_PELATIHAN => [
                'name' => 'Pelatihan',
                'icon' => 'model_training',
                'description' => 'Silakan lengkapi formulir pendaftaran pelatihan kompetensi & sertifikasi SDM RSD dr. Soebandi Jember.',
            ],
            FormQuestion::MODULE_MAGANG => [
                'name' => 'Magang',
                'icon' => 'work_outline',
                'description' => 'Silakan lengkapi formulir pengajuan praktik kerja lapangan & magang unit RSD dr. Soebandi Jember.',
            ],
            FormQuestion::MODULE_PENELITIAN => [
                'name' => 'Penelitian',
                'icon' => 'science',
                'description' => 'Silakan lengkapi formulir pengajuan izin penelitian & pengambilan data di RSD dr. Soebandi Jember.',
            ],
            default => abort(404),
        };
    }
}
