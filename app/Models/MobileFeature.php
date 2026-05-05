<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'image', 'model', 'brand', 'dimensions', 'weight', 'body_build', 'sim',
        'technology', 'display_type', 'display_size', 'display_protection',
        'multitouch', 'os', 'chipset', 'cpu', 'gpu', 'card_slot', 'internal_memory',
        'primary_camera', 'camera_feature', 'video_quality', 'secondary_camera',
        'alert', 'loudspeaker', 'quantity', 'sold_quantity', 'price', 'sshihabb007_meta'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand', 'brand_name');
    }
}
