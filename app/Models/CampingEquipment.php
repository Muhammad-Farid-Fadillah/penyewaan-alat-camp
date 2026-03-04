<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; // ⬅️ INI YANG HILANG

class CampingEquipment extends Model
{
    protected $table = 'camping_equipments';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price_per_day',
        'stock',
        'image',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
