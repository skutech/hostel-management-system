<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Hostel;
use App\Models\Allocation;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $fullRooms = Room::all()->filter(function ($room) {
            return $room->occupied >= $room->capacity;
        })->count();
        $availableRooms = $totalRooms - $fullRooms;

        $totalHostels = Hostel::count();
        $totalAllocations = Allocation::count();

        return view('admin.dashboard', compact(
            'totalRooms',
            'fullRooms',
            'availableRooms',
            'totalHostels',
            'totalAllocations'
        ));
    }
}
