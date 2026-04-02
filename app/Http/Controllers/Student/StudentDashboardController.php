<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Allocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        $application = Application::where('student_id', $student->id)->first();
        $allocation = Allocation::with(['hostel', 'room'])->where('student_id', $student->id)->first();

        return view('student.dashboard', compact('student', 'application', 'allocation'));
    }
}
