<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Infant;
use Illuminate\Support\Facades\Hash;

class CreateAccountController extends Controller
{
    public function create_account(){
        return view('user.create-account');
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female',
            'birthday' => 'required|date',
            'age' => 'required|integer|min:0',
            'contact_number' => 'required|string|max:255',
            'address' => 'required|string',
            'password' => 'required|string|min:6',
            'confirm_password' => 'required|same:password',
        ]);

        // Store user data in session for later processing
        session([
            'user_data' => [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->middle_name,
                'gender' => $request->gender,
                'birthday' => $request->birthday,
                'age' => $request->age,
                'contact_number' => $request->contact_number,
                'address' => $request->address,
                'password' => $request->password,
            ]
        ]);

        return redirect('/infant-information')->with('success', 'Account information saved. Please complete infant information.');
    }
}