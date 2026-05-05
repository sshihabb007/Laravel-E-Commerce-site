<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'email', 'product', 'date', 'status', 'address', 'payment_type', 'price', 'shihab_notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
