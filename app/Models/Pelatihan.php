<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelatihan extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'fee',
        'quota',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'integer',
            'quota' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(PelatihanRegistration::class);
    }

    /**
     * Scope trainings that are active and currently within their registration period.
     */
    public function scopeOpenForRegistration(Builder $query, ?CarbonInterface $date = null): Builder
    {
        $today = ($date ?? now())->toDateString();

        return $query
            ->where('is_active', true)
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
            })
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
            })
            ->orderBy('start_date')
            ->orderBy('name');
    }

    public function isCurrentlyOpen(?CarbonInterface $date = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $today = ($date ?? now())->startOfDay();

        if ($this->start_date && $today->lt($this->start_date->copy()->startOfDay())) {
            return false;
        }

        if ($this->end_date && $today->gt($this->end_date->copy()->startOfDay())) {
            return false;
        }

        return true;
    }

    public function periodStatus(?CarbonInterface $date = null): string
    {
        if (! $this->is_active) {
            return 'Nonaktif';
        }

        $today = ($date ?? now())->startOfDay();

        if ($this->start_date && $today->lt($this->start_date->copy()->startOfDay())) {
            return 'Akan Datang';
        }

        if ($this->end_date && $today->gt($this->end_date->copy()->startOfDay())) {
            return 'Ditutup';
        }

        return 'Dibuka';
    }
}
