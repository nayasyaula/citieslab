<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            return redirect()->intended('dashboard')
                ->with('success', 'Login successful! Welcome back.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show dashboard
     */
    public function dashboard()
    {
        return view('auth.dashboard');
    }

    /**
     * Create initial admin user (run once)
     */
    public function createAdmin()
    {
        // Check if admin already exists
        if (!User::where('email', 'admin@citieslab.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@citieslab.com',
                'password' => Hash::make('admin123'), // Change this password!
                'role' => 'admin',
            ]);
            
            return 'Admin user created successfully!';
        }
        
        return 'Admin user already exists.';
    }
}