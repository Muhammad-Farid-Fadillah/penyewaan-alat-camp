<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CampingEquipment;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home', [
            'equipments' => CampingEquipment::latest()->take(6)->get()
        ]);
    }
}
