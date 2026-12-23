<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MagangRegistration extends Model
{
    public const CATEGORY_MANDIRI = 'mandiri';
    public const CATEGORY_MITRA = 'mitra';

    protected $fillable = [
        'code',
        'category',
        'name',
        'participant_count',
        'institution_origin',
        'address',
        'profession',
        'phone',
        'email',
        'gender',
        'birth_date',
        'target_location',
        'start_date',
        'end_date',
        'duration',
        'fee',
        'notes',
        'photo_path',
        'institution_letter_path',
        'ktp_path',
        'str_path',
        'ijazah_path',
        'payment_proof_path',
        'extra_answers',
        'status',
        'status_note',
    ];

    protected function casts(): array
    {
        return [
            'participant_count' => 'integer',
            'birth_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'fee' => 'integer',
            'extra_answers' => 'array',
        ];
    }

    /**
     * Format row for the Magang data table view.
     *
     * @return array<string, mixed>
     */
    public function toTableArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'category' => $this->category ?: self::CATEGORY_MANDIRI,
            'name' => $this->name,
            'participant_count' => (int) ($this->participant_count ?: 1),
            'institution_origin' => $this->institution_origin,
            'address' => $this->address ?? '',
            'profession' => $this->profession ?? '',
            'phone' => $this->phone ?? '',
            'email' => $this->email ?? '',
            'gender' => $this->gender ?? '',
            'birth_date' => $this->birth_date?->translatedFormat('d M Y') ?? '-',
            'target_location' => $this->target_location,
            'start_date' => $this->start_date?->translatedFormat('d M Y') ?? '-',
            'end_date' => $this->end_date?->translatedFormat('d M Y') ?? '-',
            'duration' => $this->duration,
            'fee' => $this->fee,
            'notes' => $this->notes ?? '',
            'photo_file' => $this->fileName($this->photo_path),
            'photo_url' => $this->fileUrl($this->photo_path),
            'institution_letter_file' => $this->fileName($this->institution_letter_path),
            'institution_letter_url' => $this->fileUrl($this->institution_letter_path),
            'ktp_file' => $this->fileName($this->ktp_path),
            'ktp_url' => $this->fileUrl($this->ktp_path),
            'str_file' => $this->fileName($this->str_path),
            'str_url' => $this->fileUrl($this->str_path),
            'ijazah_file' => $this->fileName($this->ijazah_path),
            'ijazah_url' => $this->fileUrl($this->ijazah_path),
            'payment_proof_file' => $this->fileName($this->payment_proof_path),
            'payment_proof_url' => $this->fileUrl($this->payment_proof_path),
            'status' => $this->status,
            'status_note' => $this->status_note ?? '',
        ];
    }

    private function fileName(?string $path): string
    {
        return ($path !== null && $path !== '') ? basename($path) : '';
    }

    private function fileUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        return Storage::disk('public')->exists($path)
            ? asset('storage/' . $path)
            : null;
    }
}
