<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'first_month_commission', 'residual_commission', 'ssn', 'address', 'emergency_contact', 'dob'
    ];

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}
