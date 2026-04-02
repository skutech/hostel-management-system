<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.student-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'matric_no' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('student')->attempt($request->only('matric_no', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('student.dashboard'));
        }

        throw ValidationException::withMessages([
            'matric_no' => __('auth.failed'),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    // For demonstration/setup purposes, since we need students to test
    public function showRegisterForm()
    {
        return view('auth.student-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'matric_no' => 'required|string|unique:students',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'department' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $student = Student::create([
            'matric_no' => $request->matric_no,
            'name' => $request->name,
            'gender' => $request->gender,
            'department' => $request->department,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('student')->login($student);

        return redirect()->route('student.dashboard');
    }
}
