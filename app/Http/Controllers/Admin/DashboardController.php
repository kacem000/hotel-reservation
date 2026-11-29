<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalHotels = Hotel::count();

        $totalRooms = Room::count();

        $totalReservations = Reservation::count();

        $totalUsers = User::where('role', 'customer')->count();

        $pendingReservations = Reservation::where('status', 'pending')->count();
        //les reservations annuulees ne se comptent pas
        $totalRevenue = Payment::where('status', 'paid')
            ->whereHas('reservation', function ($query) {
                $query->where('status', '!=', 'cancelled');
            })
            ->sum('amount');

        return view('admin.dashboard', compact(
            'totalHotels',
            'totalRooms',
            'totalReservations',
            'totalUsers',
            'pendingReservations',
            'totalRevenue'
        ));
    }
}