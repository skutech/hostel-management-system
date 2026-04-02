<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Allocation;
use App\Models\Room;
use App\Models\Hostel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllocationController extends Controller
{
    public function index()
    {
        $applications = Application::with('student')->where('status', 'Pending')->get();
        $rooms = Room::with('hostel')->get();
        $allocations = Allocation::with(['student', 'hostel', 'room'])->get();

        return view('admin.allocations.index', compact('applications', 'rooms', 'allocations'));
    }

    public function allocate(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'room_id' => 'required|exists:rooms,id',
        ]);

        $application = Application::findOrFail($request->application_id);
        $student = $application->student;
        $room = Room::findOrFail($request->room_id);
        $hostel = $room->hostel;

        // 1. Check if student already allocated
        if (Allocation::where('student_id', $student->id)->exists()) {
            return back()->with('error', 'Student is already allocated a room.');
        }

        // 2. Check if gender matches
        if ($student->gender !== $hostel->gender) {
            return back()->with('error', 'Student gender does not match hostel gender.');
        }

        // 3. Check room capacity
        if ($room->occupied >= $room->capacity) {
            return back()->with('error', 'Room is already full.');
        }

        // Perform allocation in a transaction
        DB::transaction(function () use ($student, $hostel, $room, $application) {
            Allocation::create([
                'student_id' => $student->id,
                'hostel_id' => $hostel->id,
                'room_id' => $room->id,
                'allocated_at' => now(),
            ]);

            $application->update(['status' => 'Assigned']);
        });

        return redirect()->route('admin.applications')->with('success', 'Student allocated successfully.');
    }
}
