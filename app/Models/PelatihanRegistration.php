<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PelatihanRegistration extends Model
{
    protected $fillable = [
        'code',
        'pelatihan_id',
        'training_name',
        'full_name',
        'nik',
        'institution',
        'address',
        'phone',
        'email',
        'payment_proof_path',
        'payment_amount',
        'extra_answers',
        'status',
        'status_note',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'payment_amount' => 'integer',
            'extra_answers' => 'array',
            'registered_at' => 'datetime',
        ];
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }

    /**
     * Format row for the Pelatihan data table view.
     *
     * @return array<string, mixed>
     */
    public function toTableArray(): array
    {
        $proofPath = $this->payment_proof_path ?? '';
        $proofUrl = ($proofPath !== '' && Storage::disk('public')->exists($proofPath))
            ? asset('storage/' . $proofPath)
            : null;

        return [
            'id' => $this->id,
            'code' => $this->code,
            'training_name' => $this->training_name,
            'name' => $this->full_name,
            'nik' => $this->nik,
            'institution' => $this->institution,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'payment_proof_file' => $proofPath !== '' ? basename($proofPath) : '',
            'payment_proof_url' => $proofUrl,
            'payment_amount' => $this->payment_amount,
            'registered_at' => ($this->registered_at ?? $this->created_at)?->translatedFormat('d M Y') ?? '-',
            'status' => $this->status,
            'status_note' => $this->status_note ?? '',
        ];
    }
}
