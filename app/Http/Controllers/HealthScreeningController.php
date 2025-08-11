<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthScreeningController extends Controller
{
    public function submit(Request $request)
    {
        // Check if user is authenticated using session
        if (!session('user_id')) {
            return redirect()->route('user-login')->with('error', 'Please login to submit health screening.');
        }

        try {
            $userId = session('user_id');

            // Check if user already has a health screening
            $existingScreening = DB::table('health_screenings')->where('User_ID', $userId)->first();
            if ($existingScreening) {
                return redirect()->back()->with('error', 'You have already submitted a health screening. Only one screening is allowed per user.');
            }

            // Validate the request
            $request->validate([
                'civil_status' => 'required|in:Single,Married,Divorced,Widowed',
                'occupation' => 'required|string|max:255',
                // Must match enum values defined in the migration
                'type_of_donor' => 'required|in:community,private,employee,network_office_agency',
                // Medical History Questions
                'mhq_1' => 'required|in:yes,no',
                'mhq_2' => 'required|in:yes,no',
                'mhq_3' => 'required|in:yes,no',
                'mhq_4' => 'required|in:yes,no',
                'mhq_5' => 'required|in:yes,no',
                'mhq_6' => 'required|in:yes,no',
                'mhq_7' => 'required|in:yes,no',
                'mhq_8' => 'required|in:yes,no',
                'mhq_9' => 'required|in:yes,no',
                'mhq_10' => 'required|in:yes,no',
                'mhq_11' => 'required|in:yes,no',
                'mhq_12' => 'required|in:yes,no',
                'mhq_13' => 'required|in:yes,no',
                'mhq_14' => 'required|in:yes,no',
                'mhq_15' => 'required|in:yes,no',
                // Sexual History Questions
                'shq_1' => 'required|in:yes,no',
                'shq_2' => 'required|in:yes,no',
                'shq_4' => 'required|in:yes,no',
                // Donor's Infant Questions
                'diq_1' => 'required|in:yes,no',
                'diq_2' => 'required|in:yes,no',
                'diq_3' => 'required|in:yes,no',
                'diq_4' => 'required|in:yes,no',
                'diq_5' => 'required|in:yes,no',
            ]);

            // Create health screening record
            $screeningId = DB::table('health_screenings')->insertGetId([
                'User_ID' => $userId,
                'civil_status' => $request->civil_status,
                'occupation' => $request->occupation,
                'type_of_donor' => $request->type_of_donor,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert Medical History Answers
            for ($i = 1; $i <= 15; $i++) {
                $answer = $request->input("mhq_{$i}");
                $additionalInfo = null;
                
                // Handle additional info for specific questions
                if ($i == 2 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_2_reason');
                } elseif ($i == 4 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_4_reason');
                } elseif ($i == 5 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_5_reason');
                } elseif ($i == 8 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_8_amount');
                } elseif ($i == 10 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_10_reason');
                } elseif ($i == 11 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_11_supplement');
                } elseif ($i == 13 && $answer == 'yes') {
                    $additionalInfo = $request->input('mhq_13_amount');
                }

                DB::table('medical_history_answers')->insert([
                    'health_screening_id' => $screeningId,
                    'question_number' => $i,
                    'answer' => $answer,
                    'additional_info' => $additionalInfo,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Insert Sexual History Answers
            for ($i = 1; $i <= 4; $i++) {
                if ($i == 3) {
                    // Handle checkbox group for question 3
                    $answers = [];
                    if ($request->has('shq_3_bisexual')) $answers[] = 'bisexual';
                    if ($request->has('shq_3_promiscuous')) $answers[] = 'promiscuous';
                    if ($request->has('shq_3_std')) $answers[] = 'std';
                    if ($request->has('shq_3_blood')) $answers[] = 'blood';
                    if ($request->has('shq_3_drugs')) $answers[] = 'drugs';
                    
                    $answer = empty($answers) ? 'no' : 'yes';
                    $additionalInfo = empty($answers) ? null : implode(', ', $answers);
                } else {
                    $answer = $request->input("shq_{$i}");
                    $additionalInfo = null;
                }

                DB::table('sexual_history_answers')->insert([
                    'health_screening_id' => $screeningId,
                    'question_number' => $i,
                    'answer' => $answer,
                    'additional_info' => $additionalInfo,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Insert Donor's Infant Answers
            for ($i = 1; $i <= 5; $i++) {
                $answer = $request->input("diq_{$i}");
                $additionalInfo = null;
                
                // Handle additional info for specific questions
                if ($i == 4 && $answer == 'yes') {
                    $additionalInfo = $request->input('diq_4_reason');
                } elseif ($i == 5 && $answer == 'yes') {
                    $additionalInfo = $request->input('diq_5_reason');
                }

                DB::table('donor_infant_answers')->insert([
                    'health_screening_id' => $screeningId,
                    'question_number' => $i,
                    'answer' => $answer,
                    'additional_info' => $additionalInfo,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Create notification for admin
            DB::table('notifications')->insert([
                'type' => 'health_screening_submitted',
                'title' => 'New Health Screening Submitted',
                'message' => 'A new health screening has been submitted and requires review.',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Health screening submitted successfully! Please wait for admin review.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while submitting your health screening. Please try again.');
        }
    }

    public function updateStatus(Request $request, $screeningId)
    {
        try {
            $request->validate([
                'status' => 'required|in:accepted,declined',
                'admin_notes' => 'nullable|string',
            ]);

            // Update health screening status
            DB::table('health_screenings')
                ->where('Health_Screening_ID', $screeningId)
                ->update([
                    'status' => $request->status,
                    'admin_notes' => $request->admin_notes,
                    'updated_at' => now(),
                ]);

            // Get user ID for notification
            $screening = DB::table('health_screenings')->where('Health_Screening_ID', $screeningId)->first();
            
            if ($screening) {
                // Create notification for user
                $statusText = $request->status == 'accepted' ? 'accepted' : 'declined';
                DB::table('notifications')->insert([
                    'User_ID' => $screening->User_ID,
                    'type' => 'health_screening_result',
                    'title' => 'Health Screening Result',
                    'message' => "Your health screening has been {$statusText}. " . ($request->admin_notes ? "Notes: {$request->admin_notes}" : ''),
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Health screening status updated successfully']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while updating the status'], 500);
        }
    }

    public function getScreeningDetails($screeningId)
    {
        try {
            $screening = DB::table('health_screenings')
                ->join('users', 'health_screenings.User_ID', '=', 'users.User_ID')
                ->where('health_screenings.Health_Screening_ID', $screeningId)
                ->select('health_screenings.*', 'users.Full_Name', 'users.Contact_Number')
                ->first();

            if (!$screening) {
                return response()->json(['success' => false, 'message' => 'Health screening not found'], 404);
            }

            $medicalHistory = DB::table('medical_history_answers')
                ->where('health_screening_id', $screeningId)
                ->orderBy('question_number')
                ->get();

            $sexualHistory = DB::table('sexual_history_answers')
                ->where('health_screening_id', $screeningId)
                ->orderBy('question_number')
                ->get();

            $donorInfant = DB::table('donor_infant_answers')
                ->where('health_screening_id', $screeningId)
                ->orderBy('question_number')
                ->get();

            // Get user's infant information
            $infants = DB::table('infants')
                ->where('User_ID', $screening->User_ID)
                ->get();

            return response()->json([
                'success' => true,
                'screening' => $screening,
                'medical_history' => $medicalHistory,
                'sexual_history' => $sexualHistory,
                'donor_infant' => $donorInfant,
                'infants' => $infants,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching screening details'], 500);
        }
    }

    public function checkExisting()
    {
        try {
            $userId = session('user_id');
            if (!$userId) {
                return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            }

            $screening = DB::table('health_screenings')
                ->where('User_ID', $userId)
                ->first();

            if ($screening) {
                return response()->json([
                    'success' => true,
                    'hasExisting' => true,
                    'status' => $screening->status,
                    'admin_notes' => $screening->admin_notes,
                    // Raw timestamps (as stored)
                    'created_at' => $screening->created_at,
                    'updated_at' => $screening->updated_at,
                    // ISO 8601 strings with timezone for precise client parsing
                    'created_at_iso' => $screening->created_at ? \Carbon\Carbon::parse($screening->created_at)->toIso8601String() : null,
                    'updated_at_iso' => $screening->updated_at ? \Carbon\Carbon::parse($screening->updated_at)->toIso8601String() : null,
                ]);
            }

            return response()->json([
                'success' => true,
                'hasExisting' => false,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while checking health screening status'], 500);
        }
    }
}
