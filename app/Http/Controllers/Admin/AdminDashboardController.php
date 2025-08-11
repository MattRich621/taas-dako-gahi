<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        // Check if admin is logged in
        if (!session('admin_id')) {
            return redirect('/admin/pin');
        }

        // Get dashboard statistics
        $totalUsers = DB::table('users')->count();
        $totalHealthScreenings = DB::table('health_screenings')->count();
        $pendingScreenings = DB::table('health_screenings')->where('status', 'pending')->count();
        $approvedScreenings = DB::table('health_screenings')->where('status', 'approved')->count();
        $rejectedScreenings = DB::table('health_screenings')->where('status', 'rejected')->count();
        $totalDonations = DB::table('breastmilk_donations')->count();
        $totalRequests = DB::table('breastmilk_requests')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalHealthScreenings',
            'pendingScreenings',
            'approvedScreenings',
            'rejectedScreenings',
            'totalDonations',
            'totalRequests'
        ));
    }

    public function getHealthScreeningData($status = null)
    {
        try {
            $query = DB::table('health_screenings')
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
                );

            if ($status) {
                $query->where('health_screenings.status', $status);
            }

            $screenings = $query->orderBy('health_screenings.created_at', 'desc')->get();

            return response()->json(['success' => true, 'data' => $screenings]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getNotifications()
    {
        try {
            $notifications = DB::table('notifications')
                ->where('is_read', false)
                ->whereNull('User_ID') // Only fetch admin notifications (those without User_ID)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $notifications]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching notifications'], 500);
        }
    }

    public function markNotificationAsRead($notificationId)
    {
        try {
            DB::table('notifications')
                ->where('id', $notificationId)
                ->update(['is_read' => true]);

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while updating notification'], 500);
        }
    }

    public function getDonationData($type = null)
    {
        try {
            $query = DB::table('donation_history')
                ->join('users', 'donation_history.User_ID', '=', 'users.User_ID')
                ->select(
                    'donation_history.*',
                    'users.First_Name',
                    'users.Last_Name',
                    'users.Email'
                );

            if ($type) {
                $query->where('donation_history.donation_type', $type);
            }

            $donations = $query->orderBy('donation_history.created_at', 'desc')->get();

            return response()->json(['success' => true, 'data' => $donations]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching donation data'], 500);
        }
    }
}
