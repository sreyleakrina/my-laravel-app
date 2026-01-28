<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class loginController extends Controller
{
    // ==========================================
    // ផ្នែក LOGIN (ចូលប្រើប្រាស់)
    // ==========================================

    public function show()
    {
        // Return the login view
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // កែសម្រួល៖ ប្រើ route('stock.index') ដើម្បីឱ្យស៊ីគ្នាជាមួយ web.php
            return redirect()->route('stock.index');
        }

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬលេខសម្ងាត់របស់អ្នកមិនត្រឹមត្រូវឡើយ។',
        ]);
    }

    // ==========================================
    // ផ្នែក REGISTER (ចុះឈ្មោះ)
    // ==========================================

    public function showRegister()
    {
        return view('reports.Stock.Register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', 
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // កែសម្រួល៖ ប្រើ route('stock.index')
        return redirect()->route('stock.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}