<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Register User
    public function registerUser(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|min:11',
            'gender' => 'required',
            'password' => 'required|min:4'
        ]);

        // Create user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'password' => Hash::make($request->password)
        ]);

        // Redirect with success message
        return redirect('/')->with('success', 'Registration Successful! Please Login.');
    }

    // Login User
    public function loginUser(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Attempt login
        if (Auth::attempt($request->only('email', 'password'))) {
            // SUCCESS: Redirect with message here
            return redirect('/dashboard')->with('success', 'Login successful! Welcome back.');
        }

        // Login failed
        return back()->with('fail', 'Email or Password incorrect.');
    }

    // Dashboard View
    public function dashboard()
    {
        $totalUsers = User::count();
        $users = User::all(); // Fetch all users list
        return view('dashboard', compact('totalUsers', 'users'));
    }

    // Logout User
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
