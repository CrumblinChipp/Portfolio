<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); // your login.blade.php
    }

    public function login(Request $request)
    {
        // Validate inputs
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Find the user by username
        $user = User::where('username', $request->username)->first();

        if (Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->intended('/resume');
        }

        
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function ajaxLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials']);
        }

        Auth::login($user);
        return response()->json(['success' => true]);
    }

    
}
