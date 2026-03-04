<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date');

        $bookings = Booking::when($date, function ($query) use ($date) {
                $query->whereDate('start_date', $date);
            })
            ->where('status', 'approved')
            ->latest()
            ->get();

        $totalIncome = $bookings->sum('total_price');

        return view('admin.reports.bookings', compact(
            'bookings',
            'totalIncome',
            'date'
        ));
    }
}
