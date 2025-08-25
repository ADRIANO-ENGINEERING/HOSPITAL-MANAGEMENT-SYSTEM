<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Block login if user has no role (except super admin)
            if (!$user->role) {
                Auth::logout();
                return redirect()->back()->withErrors([
                    'email' => 'Your account has no assigned role. Contact admin.',
                ]);
            }

            // Redirect based on role
            return match($user->role->slug) {
                'super-admin', 'admin' => redirect()->route('users.index'),
                'receptionist'          => redirect()->route('receptionist.dashboard'),
                'doctor'                => redirect()->route('doctor.dashboard'),
                'nurse'                 => redirect()->route('nurse.dashboard'),
                'pharmacist'            => redirect()->route('pharmacist.dashboard'),
                'lab-technician'              => redirect()->route('lab.dashboard'),
                'finance'              => redirect()->route('finance.dashboard'),
                default                 => redirect('/login')->withErrors([
                                        'email' => 'Your role is not authorized to login.'
                    ]),
            };
        }

        return redirect()->back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
