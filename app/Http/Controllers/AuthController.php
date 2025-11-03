<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect('/profile');
        }

        return redirect()->route('login')->withErrors(['message' => 'Email or password is incorrect.']);
    }

    public function showRegistrationForm()
    {
        $registrationEnabled = \App\Models\Setting::where('key', 'registration_enabled')->first()->value;

        if (!$registrationEnabled) {
            return redirect()->route('login')->withErrors(['message' => 'Registration is currently disabled.']);
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Cek status registrasi
        $setting = \App\Models\Setting::where('key', 'registration_enabled')->first();
        $registrationEnabled = $setting ? $setting->value : 1;

        if (!$registrationEnabled) {
            return redirect()->route('login')->withErrors(['message' => 'Registration is currently disabled.']);
        }

        // Validasi dan buat user
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
        ]);

        return redirect()->route('login')->with('message', 'Registration successful!');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    // Update profil user
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = Auth::user();
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }

        $user->save();

        return redirect()->route('profile')->with('message', 'Profile updated successfully!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('message', 'You have been logged out.');
    }
}
