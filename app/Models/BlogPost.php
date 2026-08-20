<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'featured_image',
        'published_at',
        'seo_title',
        'meta_description',
        'focus_keyword',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
