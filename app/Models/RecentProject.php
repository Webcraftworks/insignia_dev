<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecentProject extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'category',
        'location',
        'project_year',
        'short_description',
        'description',
        'featured_image',
        'status',
        'sort_order',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(RecentProjectMedia::class)->orderBy('sort_order')->orderBy('id');
    }
}
