<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'mobile_id', 'email', 'model', 'quantity', 'price', 'tprice', 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function mobile()
    {
        return $this->belongsTo(MobileFeature::class, 'mobile_id');
    }
}
