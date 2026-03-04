<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\CampingEquipment;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug'
    ];

    /* ================= RELATIONS ================= */

    public function equipments()
    {
        return $this->hasMany(CampingEquipment::class);
    }
}
