<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationStatusUpdatedMail;
use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Support\RegistrationStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class RegistrationStatusController extends Controller
{
    public function update(Request $request, string $module, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(RegistrationStatus::all())],
            'status_note' => ['nullable', 'string', 'max:500'],
        ]);

        [$modelClass, $moduleName, $nameColumn] = match ($module) {
            FormQuestion::MODULE_PELATIHAN => [PelatihanRegistration::class, 'Pelatihan', 'full_name'],
            FormQuestion::MODULE_MAGANG => [MagangRegistration::class, 'Magang', 'name'],
            FormQuestion::MODULE_PENELITIAN => [PenelitianRegistration::class, 'Penelitian', 'name'],
            default => abort(404),
        };

        $record = $modelClass::query()->findOrFail($id);

        if ($record instanceof MagangRegistration) {
            $moduleName = $record->category === MagangRegistration::CATEGORY_MITRA ? 'Magang Mitra' : 'Magang Mandiri';
        }

        $newStatus = $validated['status'];
        $note = isset($validated['status_note']) ? trim((string) $validated['status_note']) : null;

        $record->update([
            'status' => $newStatus,
            'status_note' => $note !== '' ? $note : null,
        ]);

        $emailSent = false;
        $email = trim((string) ($record->email ?? ''));

        if (RegistrationStatus::shouldNotifyApplicant($newStatus) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($email)->send(new RegistrationStatusUpdatedMail(
                moduleName: $moduleName,
                registrationCode: $record->code,
                applicantName: (string) $record->{$nameColumn},
                status: $newStatus,
                statusNote: $record->status_note,
            ));
            $emailSent = true;
        }

        return response()->json([
            'status' => $record->status,
            'status_note' => $record->status_note ?? '',
            'email_sent' => $emailSent,
            'message' => $emailSent
                ? "Status diperbarui ke {$record->status} dan notifikasi email dikirim ke {$email}."
                : "Status pendaftaran berhasil diperbarui menjadi {$record->status}.",
        ]);
    }
}
