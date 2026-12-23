<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FormQuestion extends Model
{
    public const MODULE_PELATIHAN = 'pelatihan';
    public const MODULE_MAGANG = 'magang';
    public const MODULE_MAGANG_MANDIRI = 'magang_mandiri';
    public const MODULE_MAGANG_MITRA = 'magang_mitra';
    public const MODULE_PENELITIAN = 'penelitian';

    protected $fillable = [
        'module',
        'question_key',
        'label',
        'type',
        'subtype',
        'is_required',
        'is_locked',
        'placeholder',
        'options',
        'accept',
        'max_size_mb',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'is_locked' => 'boolean',
            'options' => 'array',
            'max_size_mb' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function scopeForModule(Builder $query, string $module): Builder
    {
        return $query->where('module', $module)->orderBy('sort_order');
    }

    /**
     * Format question attributes for the frontend form builder.
     *
     * @return array<string, mixed>
     */
    public function toBuilderArray(): array
    {
        return [
            'id' => $this->question_key,
            'label' => $this->label,
            'type' => $this->type,
            'subtype' => $this->subtype,
            'required' => $this->is_required,
            'locked' => $this->is_locked,
            'placeholder' => $this->placeholder ?? '',
            'options' => $this->options ?? [],
            'accept' => $this->accept ?? '',
            'maxSizeMb' => $this->max_size_mb,
        ];
    }
}
