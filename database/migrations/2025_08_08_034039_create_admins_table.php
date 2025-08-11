<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id('Admin_ID');
            $table->string('Full_Name');
            $table->string('Password');
            $table->string('Contact_Number');
            $table->timestamps();
        });

        // Insert static admin credentials
        DB::table('admins')->insert([
            'Full_Name' => 'System Administrator',
            'Contact_Number' => '09123456789',
            'Password' => Hash::make('admin123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
