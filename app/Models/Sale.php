<?php

// app/Models/Sale.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'sale_amount',
        'client_id',
        'status',  // <--- Ensure "status" is fillable
        'product_id',
        // any other fields you need
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

