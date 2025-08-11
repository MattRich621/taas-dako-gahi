<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard(){
        // Check if user is authenticated using session
        if (!session('user_id')) {
            return redirect()->route('user-login')->with('error', 'Please login to access the dashboard.');
        }

        return view('user.dashboard');
    }

    /**
     * Return the authenticated user's profile details needed for auto-fill
     */
    public function getProfile()
    {
        if (!session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = DB::table('users')->where('User_ID', session('user_id'))->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'full_name' => $user->Full_Name,
                'date_of_birth' => $user->Date_Of_Birth,
                'age' => $user->Age,
                'sex' => $user->Sex,
                'address' => $user->Address,
                'contact_number' => $user->Contact_Number,
            ],
        ]);
    }

    /**
     * Get user notifications
     */
    public function getUserNotifications()
    {
        if (!session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        try {
            $notifications = DB::table('notifications')
                ->where('User_ID', session('user_id'))
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $notifications]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching notifications'], 500);
        }
    }

    /**
     * Mark user notification as read
     */
    public function markUserNotificationAsRead($notificationId)
    {
        if (!session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        try {
            DB::table('notifications')
                ->where('id', $notificationId)
                ->where('User_ID', session('user_id')) // Ensure user can only mark their own notifications as read
                ->update(['is_read' => true]);

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while updating notification'], 500);
        }
    }
}
