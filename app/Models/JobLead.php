<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobLead extends Model
{
    // Tipos de vaga da Gupy → employment_type do schema.org
    public const GUPY_TYPES = [
        'vacancy_type_effective' => 'FULL_TIME',
        'vacancy_legal_entity' => 'CONTRACTOR',
        'vacancy_type_autonomous' => 'CONTRACTOR',
        'vacancy_type_temporary' => 'TEMPORARY',
        'vacancy_type_internship' => 'INTERN',
        'vacancy_type_apprentice' => 'INTERN',
        'vacancy_type_trainee' => 'FULL_TIME',
        'vacancy_type_associate' => 'OTHER',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'raw' => 'array',
            'source_published_at' => 'datetime',
            'deadline' => 'date',
        ];
    }

    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class);
    }

    public function employmentType(): string
    {
        return self::GUPY_TYPES[$this->type] ?? 'OTHER';
    }
}
