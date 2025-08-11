<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthScreeningController extends Controller
{
    public function index()
    {
        // Check if admin is logged in
        if (!session('admin_id')) {
            return redirect('/admin/pin');
        }

        // Get all health screenings with user information
        $healthScreenings = DB::table('health_screenings')
            ->join('users', 'health_screenings.User_ID', '=', 'users.User_ID')
            ->select(
                'health_screenings.Health_Screening_ID',
                'health_screenings.civil_status',
                'health_screenings.occupation',
                'health_screenings.type_of_donor',
                'health_screenings.status',
                'health_screenings.created_at',
                'health_screenings.admin_notes',
                'users.Full_Name',
                'users.Contact_Number'
            )
            ->orderBy('health_screenings.created_at', 'desc')
            ->get();

        return view('admin.health-screening', compact('healthScreenings'));
    }

    public function show($screeningId)
    {
        // Check if admin is logged in
        if (!session('admin_id')) {
            return redirect('/admin/pin');
        }

        try {
            $screening = DB::table('health_screenings')
                ->join('users', 'health_screenings.User_ID', '=', 'users.User_ID')
                ->where('health_screenings.Health_Screening_ID', $screeningId)
                ->select('health_screenings.*', 'users.Full_Name', 'users.Contact_Number')
                ->first();

            if (!$screening) {
                return redirect('/admin/health-screening')->with('error', 'Health screening not found');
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

            return view('admin.health-screening-detail', compact('screening', 'medicalHistory', 'sexualHistory', 'donorInfant', 'infants'));

        } catch (\Exception $e) {
            return redirect('/admin/health-screening')->with('error', 'An error occurred while loading the health screening');
        }
    }

    public function updateStatus(Request $request, $screeningId)
    {
        // Check if admin is logged in
        if (!session('admin_id')) {
            return redirect('/admin/pin');
        }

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

            return redirect()->back()->with('success', 'Health screening status updated successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the status');
        }
    }
}
