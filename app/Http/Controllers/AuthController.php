<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function loginShow()
    {
        return view('login');
    }
    public function registerShow()
    {
        return view('register');
    }
    public function dashboardShow()
    {
        $products = Products::all();
        return view('dashboard', compact('products'));
    }

    public function register(Request $request)
    {
        $validtor = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        if (!$validtor) {
            return redirect()->route('register')->with('error', 'All input must be required');
        }
        $user = User::create([
            'name' => $validtor['name'],
            'email' => $validtor['email'],
            'password' => Hash::make($validtor['password'])
        ]);
        Auth::login($user);
        return redirect()->route('login')->with('succes', 'Add user succesfully !');
    }
    public function login(Request $request)
    {
        $credetail = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);
        if (Auth::attempt($credetail, $request->boolean('rememberme'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboardShow')->with('succes', 'login succesfully !');
        }
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    public function logOut(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'You have been logged out.');
    }
}
