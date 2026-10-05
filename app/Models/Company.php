<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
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
        return route('companies.show', $this);
    }

    public function initials(): string
    {
        return mb_strtoupper(mb_substr(preg_replace('/[^\pL\pN]/u', '', $this->name), 0, 2));
    }
}
