<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('breastmilk_requests', function (Blueprint $table) {
            $table->id('Breastmilk_Request_ID');
            $table->unsignedBigInteger('User_ID');
            $table->unsignedBigInteger('Breastmilk_Donation_ID');
            $table->unsignedBigInteger('Admin_ID');
            $table->date('Date');
            $table->time('Time');
            $table->text('Prescription');
            $table->timestamps();
            
            $table->foreign('User_ID')->references('User_ID')->on('users')->onDelete('cascade');
            $table->foreign('Breastmilk_Donation_ID')->references('Breastmilk_Donation_ID')->on('breastmilk_donations')->onDelete('cascade');
            $table->foreign('Admin_ID')->references('Admin_ID')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('breastmilk_requests');
    }
};
