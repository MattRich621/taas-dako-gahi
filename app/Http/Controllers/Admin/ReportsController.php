<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function index()
    {
        return view('admin.reports');
    }

    public function getAllBreastmilkRequests()
    {
        try {
            // Return sample data for now
            $requests = [
                [
                    'Breastmilk_Request_ID' => 1,
                    'Full_Name' => 'John Doe',
                    'Contact_Number' => '09123456789',
                    'Date' => '2025-01-15',
                    'Time' => '10:30:00',
                    'Prescription' => 'Pediatrician prescription for infant nutrition'
                ],
                [
                    'Breastmilk_Request_ID' => 2,
                    'Full_Name' => 'Jane Smith',
                    'Contact_Number' => '09234567890',
                    'Date' => '2025-01-16',
                    'Time' => '14:20:00',
                    'Prescription' => 'Medical prescription for premature infant'
                ],
                [
                    'Breastmilk_Request_ID' => 3,
                    'Full_Name' => 'Maria Garcia',
                    'Contact_Number' => '09345678901',
                    'Date' => '2025-01-17',
                    'Time' => '09:15:00',
                    'Prescription' => 'Hospital prescription for NICU patient'
                ]
            ];
            return response()->json(['success' => true, 'data' => $requests]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getAcceptedBreastmilkRequests()
    {
        try {
            // Return sample data for accepted requests
            $requests = [
                [
                    'Breastmilk_Request_ID' => 1,
                    'Guardian_Name' => 'John Doe',
                    'Address' => '123 Main St, Manila',
                    'Phone_Number' => '09123456789',
                    'Infant_Name' => 'Baby Doe',
                    'Age' => '3 months',
                    'Dispensed_Volume' => '500ml',
                    'Date' => '2025-01-15'
                ],
                [
                    'Breastmilk_Request_ID' => 2,
                    'Guardian_Name' => 'Jane Smith',
                    'Address' => '456 Oak Ave, Quezon City',
                    'Phone_Number' => '09234567890',
                    'Infant_Name' => 'Baby Smith',
                    'Age' => '2 months',
                    'Dispensed_Volume' => '300ml',
                    'Date' => '2025-01-16'
                ]
            ];
            return response()->json(['success' => true, 'data' => $requests]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getDeclinedBreastmilkRequests()
    {
        try {
            // Return sample data for declined requests
            $requests = [
                [
                    'Breastmilk_Request_ID' => 3,
                    'Guardian_Name' => 'Maria Garcia',
                    'Address' => '789 Pine St, Makati',
                    'Phone_Number' => '09345678901',
                    'Date' => '2025-01-17',
                    'Feedback' => 'Incomplete documentation'
                ],
                [
                    'Breastmilk_Request_ID' => 4,
                    'Guardian_Name' => 'Pedro Santos',
                    'Address' => '321 Elm St, Taguig',
                    'Phone_Number' => '09456789012',
                    'Date' => '2025-01-18',
                    'Feedback' => 'Medical condition not suitable'
                ]
            ];
            return response()->json(['success' => true, 'data' => $requests]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getAllBreastmilkDonations()
    {
        try {
            // Return sample data for all donations
            $donations = [
                [
                    'Breastmilk_Donation_ID' => 1,
                    'Full_Name' => 'Sarah Johnson',
                    'Donation_Method' => 'Walk-in',
                    'Number_of_Bags' => 5,
                    'Total_Volume' => '1000ml',
                    'Date' => '2025-01-15',
                    'Time' => '09:00:00'
                ],
                [
                    'Breastmilk_Donation_ID' => 2,
                    'Full_Name' => 'Lisa Chen',
                    'Donation_Method' => 'Pickup',
                    'Number_of_Bags' => 3,
                    'Total_Volume' => '600ml',
                    'Date' => '2025-01-16',
                    'Time' => '14:30:00'
                ],
                [
                    'Breastmilk_Donation_ID' => 3,
                    'Full_Name' => 'Anna Rodriguez',
                    'Donation_Method' => 'Walk-in',
                    'Number_of_Bags' => 4,
                    'Total_Volume' => '800ml',
                    'Date' => '2025-01-17',
                    'Time' => '11:15:00'
                ]
            ];
            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getWalkInDonations()
    {
        try {
            // Fetch actual walk-in donations from donation_history table
            $donations = DB::table('donation_history')
                ->join('users', 'donation_history.User_ID', '=', 'users.User_ID')
                ->where('donation_history.donation_type', 'walk_in')
                ->where('donation_history.status', 'completed')
                ->select(
                    'donation_history.id as Breastmilk_Donation_ID',
                    'users.Full_Name as Donor_Full_Name',
                    'donation_history.number_of_bags as Number_of_Bags',
                    'donation_history.total_volume as Total_Volume_Donated',
                    'donation_history.donation_date as Date',
                    'donation_history.donation_time as Time',
                    'donation_history.created_at'
                )
                ->orderBy('donation_history.donation_date', 'desc')
                ->orderBy('donation_history.donation_time', 'desc')
                ->get();

            // Format the data for display
            $formattedDonations = $donations->map(function ($donation) {
                return [
                    'Breastmilk_Donation_ID' => $donation->Breastmilk_Donation_ID,
                    'Full_Name' => $donation->Donor_Full_Name,
                    'number_of_bags' => $donation->Number_of_Bags,
                    'total_volume' => $donation->Total_Volume_Donated,
                    'donation_date' => $donation->Date,
                    'donation_time' => $donation->Time,
                    'created_at' => $donation->created_at
                ];
            });

            return response()->json(['success' => true, 'data' => $formattedDonations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching walk-in donations: ' . $e->getMessage()], 500);
        }
    }

    public function getPickupDonations()
    {
        try {
            // Return sample data for pickup donations
            $donations = [
                [
                    'Breastmilk_Donation_ID' => 2,
                    'Donor_Full_Name' => 'Lisa Chen',
                    'Address' => '123 Donor St, Manila',
                    'Number_of_Bags' => 3,
                    'Total_Volume_Donated' => '600ml',
                    'Date' => '2025-01-16',
                    'Time' => '14:30:00'
                ],
                [
                    'Breastmilk_Donation_ID' => 4,
                    'Donor_Full_Name' => 'Maria Santos',
                    'Address' => '456 Donor Ave, Quezon City',
                    'Number_of_Bags' => 6,
                    'Total_Volume_Donated' => '1200ml',
                    'Date' => '2025-01-18',
                    'Time' => '10:45:00'
                ]
            ];
            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getUnpasteurizedDonations()
    {
        try {
            // Return sample data for unpasteurized donations
            $donations = [
                [
                    'Breastmilk_Donation_ID' => 1,
                    'Donor_Name' => 'Sarah Johnson',
                    'Number_of_Bags' => 5,
                    'Total_Volume' => '1000ml',
                    'Date' => '2025-01-15',
                    'Time' => '09:00:00'
                ],
                [
                    'Breastmilk_Donation_ID' => 2,
                    'Donor_Name' => 'Lisa Chen',
                    'Number_of_Bags' => 3,
                    'Total_Volume' => '600ml',
                    'Date' => '2025-01-16',
                    'Time' => '14:30:00'
                ]
            ];
            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getPasteurizedDonations()
    {
        try {
            // Return sample data for pasteurized donations
            $donations = [
                [
                    'Breastmilk_Donation_ID' => 3,
                    'Batch_Number' => 'BATCH-001',
                    'Donor_Name' => 'Anna Rodriguez',
                    'Number_of_Bags' => 4,
                    'Total_Volume' => '800ml',
                    'Date_Pasteurized' => '2025-01-17',
                    'Time_Pasteurized' => '16:00:00'
                ],
                [
                    'Breastmilk_Donation_ID' => 4,
                    'Batch_Number' => 'BATCH-002',
                    'Donor_Name' => 'Maria Santos',
                    'Number_of_Bags' => 6,
                    'Total_Volume' => '1200ml',
                    'Date_Pasteurized' => '2025-01-18',
                    'Time_Pasteurized' => '15:30:00'
                ]
            ];
            return response()->json(['success' => true, 'data' => $donations]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getDispensedDonations()
    {
        try {
            // Return sample data for dispensed donations
            $dispensed = [
                [
                    'Dispense_ID' => 1,
                    'Guardian_Name' => 'John Doe',
                    'Volume' => '500ml',
                    'Recipient_Name' => 'Baby Doe',
                    'Donor_Name' => 'Sarah Johnson',
                    'Batch_Number' => null,
                    'Date' => '2025-01-15',
                    'Time' => '10:30:00'
                ],
                [
                    'Dispense_ID' => 2,
                    'Guardian_Name' => 'Jane Smith',
                    'Volume' => '300ml',
                    'Recipient_Name' => 'Baby Smith',
                    'Donor_Name' => null,
                    'Batch_Number' => 'BATCH-001',
                    'Date' => '2025-01-16',
                    'Time' => '14:20:00'
                ]
            ];
            return response()->json(['success' => true, 'data' => $dispensed]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }

    public function getMonthlyReports()
    {
        try {
            // Return sample data for monthly reports
            $reports = [
                [
                    'Month' => 'January 2025',
                    'Total_Donation' => 15,
                    'Total_Volume' => '3000ml',
                    'Total_Requests' => 8,
                    'Total_Volume_Requested' => '2400ml'
                ],
                [
                    'Month' => 'February 2025',
                    'Total_Donation' => 12,
                    'Total_Volume' => '2400ml',
                    'Total_Requests' => 6,
                    'Total_Volume_Requested' => '1800ml'
                ],
                [
                    'Month' => 'March 2025',
                    'Total_Donation' => 18,
                    'Total_Volume' => '3600ml',
                    'Total_Requests' => 10,
                    'Total_Volume_Requested' => '3000ml'
                ]
            ];
            return response()->json(['success' => true, 'data' => $reports]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while fetching data'], 500);
        }
    }
}
