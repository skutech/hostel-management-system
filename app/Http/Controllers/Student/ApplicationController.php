<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $student = Auth::guard('student')->user();

        // 1. Check if student already applied
        if (Application::where('student_id', $student->id)->exists()) {
            return back()->with('error', 'You have already applied for hostel accommodation.');
        }

        Application::create([
            'student_id' => $student->id,
            'status' => 'Pending',
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Application submitted successfully.');
    }
}
