<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    public function showPinVerification()
    {
        return view('admin.pin-verification');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|string|size:4',
        ]);

        if ($request->pin === '8080') {
            session(['admin_pin_verified' => true]);
            return redirect('/admin/login')->with('success', 'PIN verified successfully. Please log in.');
        }

        return back()->withErrors(['pin' => 'Invalid PIN code.'])->withInput($request->only('pin'));
    }

    public function showLogin()
    {
        // Check if PIN has been verified
        if (!session('admin_pin_verified')) {
            return redirect('/admin/pin');
        }
        
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('Contact_Number', $request->phone_number)->first();

        if ($admin && Hash::check($request->password, $admin->Password)) {
            session([
                'admin_id' => $admin->Admin_ID,
                'admin_name' => $admin->Full_Name,
                'admin_type' => 'admin'
            ]);

            return redirect('/admin/dashboard')->with('success', 'Welcome back, ' . $admin->Full_Name . '!');
        }

        return back()->withErrors(['phone_number' => 'The provided credentials do not match our records.'])->withInput($request->only('phone_number'));
    }

    public function logout()
    {
        session()->flush();
        return redirect('/')->with('success', 'You have been successfully logged out.');
    }

    public function clearPinSession()
    {
        session()->forget('admin_pin_verified');
        return redirect('/')->with('success', 'Admin session cleared.');
    }
}
