<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // If your table is literally named "products," you can omit this:
    // protected $table = 'products';

    // If you want to mass-assign fields:
    protected $fillable = [
        'name',
        'description',
        // any other columns
    ];

    // If you store timestamps, you can keep the default:
    // public $timestamps = true;
}
