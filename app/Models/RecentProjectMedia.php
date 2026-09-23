<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecentProjectMedia extends Model
{
    protected $table = 'recent_project_media';

    protected $fillable = [
        'recent_project_id',
        'file_type',
        'file_path',
        'original_name',
        'mime_type',
        'sort_order',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(RecentProject::class, 'recent_project_id');
    }
}
