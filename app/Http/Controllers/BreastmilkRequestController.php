<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BreastmilkRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'recipient_name' => 'required|string|max:255',
                'recipient_dob' => 'required|date|before:today',
                'recipient_weight' => 'required|numeric|min:0',
                'contact_number' => 'required|string|max:20',
                'medical_condition' => 'required|string|max:1000',
                'requested_volume' => 'required|integer|min:50|max:2000',
                'needed_by_date' => 'required|date|after:today',
                'prescription_image' => 'required|file|mimes:jpeg,jpg,png,pdf|max:5120', // 5MB max
            ]);

            // Get the authenticated user from session
            $userId = session('user_id');
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            }

            // Handle file upload
            $prescriptionPath = null;
            if ($request->hasFile('prescription_image')) {
                $file = $request->file('prescription_image');
                $fileName = time() . '_' . $userId . '_' . $file->getClientOriginalName();
                $prescriptionPath = $file->storeAs('prescriptions', $fileName, 'public');
            }

            // Insert breastmilk request into database
            $requestId = DB::table('breastmilk_requests')->insertGetId([
                'User_ID' => $userId,
                'recipient_name' => $request->recipient_name,
                'recipient_dob' => $request->recipient_dob,
                'recipient_weight' => $request->recipient_weight,
                'contact_number' => $request->contact_number,
                'medical_condition' => $request->medical_condition,
                'requested_volume' => $request->requested_volume,
                'needed_by_date' => $request->needed_by_date,
                'prescription_image_path' => $prescriptionPath,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create notification for admin
            DB::table('notifications')->insert([
                'title' => 'New Breastmilk Request',
                'message' => 'A new breastmilk request has been submitted by ' . session('user_name') . ' for ' . $request->recipient_name,
                'type' => 'breastmilk_request',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true, 
                'message' => 'Breastmilk request submitted successfully',
                'request_id' => $requestId
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred while submitting the request: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get user's breastmilk requests
    public function getUserRequests()
    {
        if (!session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        try {
            $requests = DB::table('breastmilk_requests')
                ->where('User_ID', session('user_id'))
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $requests]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching requests'], 500);
        }
    }
}
