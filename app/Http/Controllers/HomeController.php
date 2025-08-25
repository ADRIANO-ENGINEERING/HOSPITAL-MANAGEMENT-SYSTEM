<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // Welcome / Landing Page
    public function home()
    {
        return view('home');
    }

    // About Page
    public function about()
    {
        return view('about');
    }

    // Contact Page
    public function contact()
    {
        return view('contact');
    }

    // Login Page
    public function login()
    {
        return view('auth.login');
    }

    // Register Page
    public function register()
    {
        return view('auth.register');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // Dashboard (Protected)
    public function dashboard()
    {
        $user = Auth::user();

        // Example: Different dashboard view based on role
        switch ($user->role) {
            case 'admin':
                return view('dashboard.admin', compact('user'));
            case 'doctor':
                return view('dashboard.doctor', compact('user'));
            case 'nurse':
                return view('dashboard.nurse', compact('user'));
            case 'receptionist':
                return view('dashboard.receptionist', compact('user'));
            case 'pharmacist':
                return view('dashboard.pharmacist', compact('user'));
            case 'labtechnician':
                return view('dashboard.labtechnician', compact('user'));
            case 'finance':
                return view('dashboard.finance', compact('user'));
            default:
                return view('dashboard.patient', compact('user'));
        }
    }
}
