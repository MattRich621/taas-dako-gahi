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
        Schema::create('breastmilk_donations', function (Blueprint $table) {
            $table->id('Breastmilk_Donation_ID');
            $table->unsignedBigInteger('Health_Screening_ID');
            $table->enum('Donation_Method', ['manual', 'pump']);
            $table->integer('Number_Of_Bag');
            $table->decimal('Volume_Per_Bag', 5, 2); // Volume in ml with 2 decimal places
            $table->date('Donation_Date');
            $table->time('Donation_Time');
            $table->timestamps();
            
            $table->foreign('Health_Screening_ID')->references('Health_Screening_ID')->on('health_screenings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('breastmilk_donations');
    }
};
