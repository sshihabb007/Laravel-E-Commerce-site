<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['brand_name', 'mehedi_brand_identifier'];

    public function mobiles()
    {
        return $this->hasMany(MobileFeature::class, 'brand', 'brand_name');
    }
}
