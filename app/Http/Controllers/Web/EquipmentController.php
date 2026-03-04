<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CampingEquipment;

class EquipmentController extends Controller
{
    public function index()
    {
        return view('pages.equipments.index', [
            'equipments' => CampingEquipment::with('category')->get()
        ]);
    }

    public function show($slug)
    {
        return view('pages.equipments.show', [
            'equipment' => CampingEquipment::where('slug', $slug)
                ->with('category')
                ->firstOrFail()
        ]);
    }
}
