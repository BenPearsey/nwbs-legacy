<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_type',
        'folder',
        'uploaded_by',
    ];

    // Relationship to User (Uploader)
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
