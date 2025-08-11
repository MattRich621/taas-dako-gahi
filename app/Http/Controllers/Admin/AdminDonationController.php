<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WalkInRequest;

class AdminDonationController extends Controller
{
    public function index()
    {
        return view('admin.donations');
    }

    // Get all donations
    public function getAllDonations()
    {
        try {
            $donations = DB::table('donation_history')
                ->join('users', 'donation_history.User_ID', '=', 'users.User_ID')
                ->select(
                    'donation_history.*',
                    'users.Full_Name',
                    'users.Contact_Number'
                )
                ->orderBy('donation_history.created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching donations'], 500);
        }
    }

    // Get donations by type
    public function getDonationsByType($type)
    {
        try {
            $donations = DB::table('donation_history')
                ->join('users', 'donation_history.User_ID', '=', 'users.User_ID')
                ->where('donation_history.donation_type', $type)
                ->select(
                    'donation_history.*',
                    'users.Full_Name',
                    'users.Contact_Number'
                )
                ->orderBy('donation_history.created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching donations'], 500);
        }
    }

    // Update donation status
    public function updateDonationStatus(Request $request, $donationId)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,approved,completed,rejected',
                'admin_notes' => 'nullable|string',
                'number_of_bags' => 'nullable|integer|min:1',
                'total_volume' => 'nullable|numeric|min:1',
            ]);

            $donation = DB::table('donation_history')
                ->where('id', $donationId)
                ->first();

            if (!$donation) {
                return response()->json(['success' => false, 'message' => 'Donation not found'], 404);
            }

            $updateData = [
                'status' => $request->status,
                'admin_notes' => $request->admin_notes,
                'updated_at' => now(),
            ];

            // For walk-in donations, admin can add the actual data after collection
            if ($request->status === 'completed' && $donation->donation_type === 'walk_in') {
                if ($request->number_of_bags && $request->total_volume) {
                    $updateData['number_of_bags'] = $request->number_of_bags;
                    $updateData['total_volume'] = $request->total_volume;
                }
            }

            // For home collection, admin can verify and update the data
            if ($request->status === 'completed' && $donation->donation_type === 'home_collection') {
                if ($request->number_of_bags) {
                    $updateData['number_of_bags'] = $request->number_of_bags;
                }
                if ($request->total_volume) {
                    $updateData['total_volume'] = $request->total_volume;
                }
            }

            DB::table('donation_history')
                ->where('id', $donationId)
                ->update($updateData);

            // Create notification for user
            $userName = DB::table('users')->where('User_ID', $donation->User_ID)->value('Full_Name');
            
            DB::table('notifications')->insert([
                'title' => 'Donation Status Updated',
                'message' => 'Your ' . $donation->donation_type . ' donation has been ' . $request->status . '.',
                'type' => 'donation_status',
                'User_ID' => $donation->User_ID,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Donation status updated successfully']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while updating donation status'], 500);
        }
    }

    // Get donation details
    public function getDonationDetails($donationId)
    {
        try {
            $donation = DB::table('donation_history')
                ->join('users', 'donation_history.User_ID', '=', 'users.User_ID')
                ->where('donation_history.id', $donationId)
                ->select(
                    'donation_history.*',
                    'users.Full_Name',
                    'users.Contact_Number',
                    'users.Address'
                )
                ->first();

            if (!$donation) {
                return response()->json(['success' => false, 'message' => 'Donation not found'], 404);
            }

            return response()->json(['success' => true, 'data' => $donation]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching donation details'], 500);
        }
    }

    // Get donation statistics
    public function getDonationStats()
    {
        try {
            $stats = [
                'total_donations' => DB::table('donation_history')->count(),
                'pending_donations' => DB::table('donation_history')->where('status', 'pending')->count(),
                'approved_donations' => DB::table('donation_history')->where('status', 'approved')->count(),
                'completed_donations' => DB::table('donation_history')->where('status', 'completed')->count(),
                'walk_in_donations' => DB::table('donation_history')->where('donation_type', 'walk_in')->count(),
                'home_collection_donations' => DB::table('donation_history')->where('donation_type', 'home_collection')->count(),
                'total_volume' => DB::table('donation_history')->whereNotNull('total_volume')->sum('total_volume'),
                'total_bags' => DB::table('donation_history')->whereNotNull('number_of_bags')->sum('number_of_bags'),
            ];

            return response()->json(['success' => true, 'data' => $stats]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching statistics'], 500);
        }
    }

    // Get pending walk-in requests
    public function getPendingWalkInRequests()
    {
        try {
            $requests = WalkInRequest::with('user')
                ->where('status', 'pending')
                ->orderBy('donation_date', 'asc')
                ->orderBy('donation_time', 'asc')
                ->get();

            return response()->json(['success' => true, 'data' => $requests]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching walk-in requests'], 500);
        }
    }

    // Confirm walk-in donation
    public function confirmWalkInDonation(Request $request, $requestId)
    {
        try {
            $request->validate([
                'number_of_bags' => 'required|integer|min:1',
                'total_volume_donated' => 'required|numeric|min:1',
                'admin_notes' => 'nullable|string|max:500',
            ]);

            $walkInRequest = WalkInRequest::find($requestId);
            if (!$walkInRequest) {
                return response()->json(['success' => false, 'message' => 'Walk-in request not found'], 404);
            }

            // Create donation record in donation_history
            $donationId = DB::table('donation_history')->insertGetId([
                'User_ID' => $walkInRequest->user_id,
                'donation_type' => 'walk_in',
                'donation_date' => $walkInRequest->donation_date,
                'donation_time' => $walkInRequest->donation_time,
                'number_of_bags' => $request->number_of_bags,
                'total_volume' => $request->total_volume_donated,
                'status' => 'completed',
                'admin_notes' => $request->admin_notes ?: 'Walk-in donation confirmed by admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update walk-in request status
            $walkInRequest->update(['status' => 'confirmed']);

            // Create notification for user
            DB::table('notifications')->insert([
                'title' => 'Walk-in Donation Confirmed',
                'message' => 'Your walk-in donation has been successfully recorded. Thank you for your contribution!',
                'type' => 'donation_confirmed',
                'User_ID' => $walkInRequest->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Walk-in donation confirmed successfully']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while confirming donation: ' . $e->getMessage()], 500);
        }
    }
}
