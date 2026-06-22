<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        // 1. Grab the search input string from the filter form
        $search = $request->input('search');

        // 2. Query reservations with 'user' and 'book' pre-loaded to prevent slow queries
        $reservations = Reservation::with(['user', 'book'])
            ->when($search, function ($query) use ($search) {
                // Filter by member's full name inside the users relationship table
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('full_name', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15); // Splitting results into neat pages of 15 items

        return view('admin.reservations.index', compact('reservations', 'search'));
    }
}