<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentCategory extends Model
{
    protected $fillable = ['title', 'description', 'role_access'];

    public function documents()
    {
        return $this->hasMany(Document::class, 'category_id');
    }
}
