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
        Schema::create('health_screening_donors_infant', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Health_Screening_ID');
            $table->unsignedBigInteger('DIQ_ID');
            $table->text('Answer_1')->nullable();
            $table->text('Answer_2')->nullable();
            $table->text('Answer_3')->nullable();
            $table->text('Answer_4')->nullable();
            $table->text('Answer_5')->nullable();
            $table->timestamps();
            
            $table->foreign('Health_Screening_ID')->references('Health_Screening_ID')->on('health_screenings')->onDelete('cascade');
            $table->foreign('DIQ_ID')->references('DIQ_ID')->on('donors_infant_questions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_screening_donors_infant');
    }
};
