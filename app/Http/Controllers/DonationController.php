<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WalkInRequest;

class DonationController extends Controller
{
    public function walkIn(Request $request)
    {
        // Check if user is authenticated using session
        if (!session('user_id')) {
            return redirect()->route('user-login')->with('error', 'Please login to submit donation requests.');
        }

        try {
            // Validate the request
            $request->validate([
                'donation_date' => 'required|date|after:today',
                'donation_time' => 'required|string',
            ]);

            // Get the authenticated user from session
            $userId = session('user_id');
            if (!$userId) {
                return redirect()->back()->with('error', 'User not authenticated.');
            }

            // Check if user has completed health screening and been accepted
            $healthScreening = DB::table('health_screenings')
                ->where('User_ID', $userId)
                ->where('Status', 'accepted')
                ->first();

            if (!$healthScreening) {
                return redirect()->back()->with('error', 'You must complete and be accepted for health screening before donating.');
            }

            // Validate selected date and time
            $selectedDate = $request->donation_date;
            $selectedTime = $request->donation_time;

            // Check if the date is available
            $weekDay = DB::table('admin_week_availability')
                ->where('date', $selectedDate)
                ->where('is_available', true)
                ->first();

            if (!$weekDay) {
                return redirect()->back()->with('error', 'Selected date is not available for donations.');
            }

            // Check if the specific time slot is available
            $timeSlotAvailable = DB::table('admin_time_slots')
                ->where('date', $selectedDate)
                ->where('time_slot', $selectedTime)
                ->where('is_available', true)
                ->exists();

            if (!$timeSlotAvailable) {
                return redirect()->back()->with('error', 'Selected time slot is not available. Please choose a different time.');
            }

            // Check if slot is already booked
            $existingBooking = WalkInRequest::where('donation_date', $selectedDate)
                ->where('donation_time', $selectedTime)
                ->where('status', 'pending')
                ->first();

            if ($existingBooking) {
                return redirect()->back()->with('error', 'This time slot is already booked. Please select a different time.');
            }

            // Get user's full name
            $user = DB::table('users')->where('User_ID', $userId)->first();

            // Create walk-in request
            WalkInRequest::create([
                'user_id' => $userId,
                'donor_name' => $user->Full_Name,
                'donation_date' => $selectedDate,
                'donation_time' => $selectedTime,
                'status' => 'pending'
            ]);

            // Create notification for admin
            DB::table('notifications')->insert([
                'title' => 'New Walk-in Donation Request',
                'message' => 'A new walk-in donation request has been submitted by ' . $user->Full_Name . ' for ' . date('M d, Y', strtotime($selectedDate)) . ' at ' . $selectedTime,
                'type' => 'walk_in_request',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('dashboard')->with('success', 'Walk-in donation request submitted successfully! We will contact you to confirm your appointment.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while submitting the donation request. Please try again.');
        }
    }

    public function homeCollection(Request $request)
    {
        // Check if user is authenticated using session
        if (!session('user_id')) {
            return redirect()->route('user-login')->with('error', 'Please login to submit donation requests.');
        }

        try {
            // Validate the request
            $request->validate([
                'number_of_bags' => 'required|integer|min:1',
                'total_volume' => 'required|numeric|min:1',
                'donation_date' => 'required|date|after:today',
                'donation_time' => 'required|string',
                'pickup_address' => 'required|string|max:500',
            ]);

            // Get the authenticated user from session
            $userId = session('user_id');
            if (!$userId) {
                return redirect()->back()->with('error', 'User not authenticated.');
            }

            // Check if user has completed health screening and been accepted
            $healthScreening = DB::table('health_screenings')
                ->where('User_ID', $userId)
                ->where('Status', 'accepted')
                ->first();

            if (!$healthScreening) {
                return redirect()->back()->with('error', 'You must complete and be accepted for health screening before donating.');
            }

            // Check if the selected date and time is available
            $selectedDate = $request->donation_date;
            $selectedTime = $request->donation_time;
            $dayOfWeek = strtolower(date('l', strtotime($selectedDate)));

            $weekDay = DB::table('admin_week_availability')->where('date', $selectedDate)->first();
            if ($weekDay) {
                if (!$weekDay->is_available) {
                    return redirect()->back()->with('error', 'Selected date is not available for pickups.');
                }
                if ($selectedTime < $weekDay->start_time || $selectedTime > $weekDay->end_time) {
                    return redirect()->back()->with('error', 'Selected time is not within available hours. Available hours: ' . $weekDay->start_time . ' - ' . $weekDay->end_time);
                }
            } else {
                $dayOfWeek = strtolower(date('l', strtotime($selectedDate)));
                $availability = DB::table('admin_availability_settings')
                    ->where('day_of_week', ucfirst($dayOfWeek))
                    ->where('is_available', true)
                    ->first();
                if (!$availability) {
                    return redirect()->back()->with('error', 'Selected date is not available for pickups.');
                }
                if ($selectedTime < $availability->start_time || $selectedTime > $availability->end_time) {
                    return redirect()->back()->with('error', 'Selected time is not within available hours. Available hours: ' . $availability->start_time . ' - ' . $availability->end_time);
                }
            }

            // Create donation record
            $donationId = DB::table('donation_history')->insertGetId([
                'User_ID' => $userId,
                'donation_type' => 'home_collection',
                'number_of_bags' => $request->number_of_bags,
                'total_volume' => $request->total_volume,
                'donation_date' => $selectedDate,
                'donation_time' => $selectedTime,
                'pickup_address' => $request->pickup_address,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create notification for admin
            DB::table('notifications')->insert([
                'title' => 'New Home Collection Request',
                'message' => 'A new home collection request has been submitted for ' . date('M d, Y', strtotime($selectedDate)) . ' at ' . $selectedTime,
                'type' => 'donation_request',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('dashboard')->with('success', 'Home collection request submitted successfully! We will contact you to confirm pickup details.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while submitting the donation request. Please try again.');
        }
    }

    // Get availability for the calendar
    public function getAvailability(Request $request)
    {
        try {
            $month = $request->input('month', date('m'));
            $year = $request->input('year', date('Y'));

            $startDate = new \DateTime("{$year}-{$month}-01");
            $endDate = new \DateTime(date('Y-m-t', $startDate->getTimestamp()));

            // Get all available days from admin_week_availability table
            $weeklyAvailability = DB::table('admin_week_availability')
                ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->where('is_available', true)
                ->get();

            $availability = [];

            foreach ($weeklyAvailability as $day) {
                // Check if there are any available time slots for this day
                $hasTimeSlots = DB::table('admin_time_slots')
                    ->where('date', $day->date)
                    ->where('is_available', true)
                    ->exists();

                if ($hasTimeSlots) {
                    $availability[] = [
                        'date' => $day->date,
                        'is_available' => true
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'availability' => $availability
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching availability: ' . $e->getMessage()]);
        }
    }

    // Get available time slots for a specific date
    public function getAvailableSlots(Request $request)
    {
        try {
            $date = $request->input('date');

            // Check if the date is available
            $weekDay = DB::table('admin_week_availability')
                ->where('date', $date)
                ->where('is_available', true)
                ->first();

            if (!$weekDay) {
                return response()->json(['success' => false, 'message' => 'No availability for this date']);
            }

            // Get available time slots for this date
            $availableTimeSlots = DB::table('admin_time_slots')
                ->where('date', $date)
                ->where('is_available', true)
                ->pluck('time_slot')
                ->toArray();

            if (empty($availableTimeSlots)) {
                return response()->json(['success' => false, 'message' => 'No time slots available for this date']);
            }

            // Filter out already booked slots
            $bookedSlots = DB::table('donation_history')
                ->where('donation_date', $date)
                ->where('donation_type', 'walk_in')
                ->whereIn('status', ['pending', 'approved'])
                ->pluck('donation_time')
                ->toArray();

            $availableSlots = array_diff($availableTimeSlots, $bookedSlots);

            return response()->json([
                'success' => true,
                'slots' => array_values($availableSlots) // Re-index array
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching available slots: ' . $e->getMessage()]);
        }
    }

    // Get user's donation history
    public function getUserDonationHistory()
    {
        if (!session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        try {
            $donations = DB::table('donation_history')
                ->where('User_ID', session('user_id'))
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching donation history'], 500);
        }
    }
}
