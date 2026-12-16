<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendidikanMitra extends Model
{
    protected $fillable = [
        'institution_name',
        'student_count',
        'quota',
        'active_period',
        'revenue_amount',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'student_count' => 'integer',
            'quota' => 'integer',
            'revenue_amount' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
