<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Adding test availability data...\n";

// Clear existing data
DB::table('admin_time_slots')->where('date', '>=', date('Y-m-d'))->delete();
DB::table('admin_week_availability')->where('date', '>=', date('Y-m-d'))->delete();

// Add availability for next 10 days to ensure we have data
for ($i = 0; $i < 10; $i++) {
    $date = date('Y-m-d', strtotime("+$i days"));
    
    // Add day availability
    DB::table('admin_week_availability')->insert([
        'date' => $date,
        'is_available' => true,
        'start_time' => '08:00',
        'end_time' => '17:00',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    // Add time slots
    $timeSlots = ['09:00', '11:00', '13:00', '15:00'];
    foreach ($timeSlots as $timeSlot) {
        DB::table('admin_time_slots')->insert([
            'date' => $date,
            'time_slot' => $timeSlot,
            'is_available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    echo "Added availability for $date\n";
}

echo "Test data created successfully!\n";
echo "Available dates: " . DB::table('admin_week_availability')->where('is_available', true)->count() . "\n";
echo "Available time slots: " . DB::table('admin_time_slots')->where('is_available', true)->count() . "\n";
