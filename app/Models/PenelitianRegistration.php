<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenelitianRegistration extends Model
{
    protected $fillable = [
        'code',
        'name',
        'phone',
        'institution_origin',
        'institution_type',
        'research_type',
        'profession',
        'education_level',
        'research_title',
        'data_collection',
        'satisfaction_score',
        'social_proof_path',
        'payment_proof_path',
        'payment_amount',
        'extra_answers',
        'status',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'satisfaction_score' => 'integer',
            'payment_amount' => 'integer',
            'extra_answers' => 'array',
            'registered_at' => 'datetime',
        ];
    }

    /**
     * Format row for the Penelitian data table view.
     *
     * @return array<string, mixed>
     */
    public function toTableArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'phone' => $this->phone,
            'institution_origin' => $this->institution_origin,
            'institution_type' => $this->institution_type,
            'research_type' => $this->research_type,
            'profession' => $this->profession,
            'education_level' => $this->education_level,
            'research_title' => $this->research_title,
            'data_collection' => $this->data_collection,
            'satisfaction_score' => $this->satisfaction_score,
            'social_proof_file' => $this->social_proof_path ?? '',
            'payment_proof_file' => $this->payment_proof_path ?? '',
            'registered_at' => ($this->registered_at ?? $this->created_at)?->translatedFormat('d M Y') ?? '-',
            'status' => $this->status,
        ];
    }
}
