<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CampingEquipment;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBookings'   => Booking::count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'totalEquipments' => CampingEquipment::count(),
            'totalCategories' => Category::count(),
        ]);
    }
}
