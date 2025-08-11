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
        Schema::create('health_screening_medical_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Health_Screening_ID');
            $table->unsignedBigInteger('MHQ_ID');
            $table->text('Answer_1')->nullable();
            $table->text('Answer_2')->nullable();
            $table->text('Answer_3')->nullable();
            $table->text('Answer_4')->nullable();
            $table->text('Answer_5')->nullable();
            $table->text('Answer_6')->nullable();
            $table->text('Answer_7')->nullable();
            $table->text('Answer_8')->nullable();
            $table->text('Answer_9')->nullable();
            $table->text('Answer_10')->nullable();
            $table->text('Answer_11')->nullable();
            $table->text('Answer_12')->nullable();
            $table->text('Answer_13')->nullable();
            $table->text('Answer_14')->nullable();
            $table->text('Answer_15')->nullable();
            $table->timestamps();
            
            $table->foreign('Health_Screening_ID')->references('Health_Screening_ID')->on('health_screenings')->onDelete('cascade');
            $table->foreign('MHQ_ID')->references('MHQ_ID')->on('medical_history_questions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_screening_medical_history');
    }
};
