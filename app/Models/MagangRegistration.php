<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MagangRegistration extends Model
{
    protected $fillable = [
        'code',
        'name',
        'institution_origin',
        'target_location',
        'start_date',
        'end_date',
        'duration',
        'fee',
        'notes',
        'extra_answers',
        'status',
    ];

    protected function casts(): array
    {
        return [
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
            'code' => $this->code,
            'name' => $this->name,
            'institution_origin' => $this->institution_origin,
            'target_location' => $this->target_location,
            'start_date' => $this->start_date?->translatedFormat('d M Y') ?? '-',
            'end_date' => $this->end_date?->translatedFormat('d M Y') ?? '-',
            'duration' => $this->duration,
            'fee' => $this->fee,
            'notes' => $this->notes ?? '',
            'status' => $this->status,
        ];
    }
}
