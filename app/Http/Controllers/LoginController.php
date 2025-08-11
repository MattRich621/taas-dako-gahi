<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(){
        return view('user.user-login');
    }

    public function authenticate(Request $request)
    {
        // Validate the request
        $request->validate([
            'contact_number' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by contact number
        $user = User::where('Contact_Number', $request->contact_number)->first();

        // Check if user exists and password is correct
        if ($user && Hash::check($request->password, $user->Password)) {
            // Store user info in session
            session([
                'user_id' => $user->User_ID,
                'user_name' => $user->Full_Name,
                'user_type' => $user->User_Type
            ]);

            return redirect('/dashboard')->with('success', 'Welcome back, ' . $user->Full_Name . '!');
        }

        // Invalid credentials
        return back()->withErrors([
            'contact_number' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('contact_number'));
    }

    public function logout()
    {
        // Clear all session data
        session()->flush();
        
        return redirect('/')->with('success', 'You have been successfully logged out.');
    }
}
