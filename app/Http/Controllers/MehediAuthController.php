<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MehediAuthController extends Controller
{
    public function showLogin()
    {
        return view('mehedi_login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showRegister()
    {
        return view('shihab_register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:20',
            'email' => 'required|email|unique:users',
            'gender' => 'required|string|max:8',
            'dob' => 'required|date',
            'password' => 'required|string|min:6',
            'phone' => 'required|string|max:15',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['type'] = 'user';
        $validated['shihab_identifier'] = 'sshihabb007';

        $user = User::create($validated);
        Auth::login($user);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Logged out successfully');
    }

    public function editProfile()
    {
        return view('sshihabb007_update_profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        // Just a basic update for now to make the route work
        $user->update($request->only(['first_name', 'last_name', 'phone']));
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
