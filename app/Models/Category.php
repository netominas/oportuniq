<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = ['id'];

    public function jobPosts(): HasMany
    {
        return $this->hasMany(JobPost::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function url(): string
    {
        return route('categories.show', $this);
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: "Vagas Home Office de {$this->name}";
    }

    public function seoDescription(): string
    {
        return $this->meta_description
            ?: "Vagas home office de {$this->name} verificadas, com requisitos, salário e link direto para a candidatura oficial.";
    }
}
