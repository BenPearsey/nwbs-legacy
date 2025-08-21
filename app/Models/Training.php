<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'file_path',
        'media_type',  // new: either 'file' or 'video'
        'video_url',   // new: the YouTube URL when media_type is video
        'role_access'
    ];

    public function category()
    {
        return $this->belongsTo(TrainingCategory::class, 'category_id');
    }
}
