<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Current date: " . date('Y-m-d') . "\n";
echo "Current month: " . date('Y-m') . "\n";

// Clear existing data
DB::table('admin_time_slots')->delete();
DB::table('admin_week_availability')->delete();

// Add availability for today and next 15 days
for ($i = 0; $i < 15; $i++) {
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

echo "\nData summary:\n";
echo "Available dates: " . DB::table('admin_week_availability')->where('is_available', true)->count() . "\n";
echo "Available time slots: " . DB::table('admin_time_slots')->where('is_available', true)->count() . "\n";

// Show sample dates
$sampleDates = DB::table('admin_week_availability')->where('is_available', true)->limit(5)->pluck('date');
echo "Sample available dates: " . implode(', ', $sampleDates->toArray()) . "\n";
