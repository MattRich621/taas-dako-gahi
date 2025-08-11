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
        Schema::create('health_screenings', function (Blueprint $table) {
            $table->id('Health_Screening_ID');
            $table->unsignedBigInteger('User_ID');
            $table->string('civil_status');
            $table->string('occupation');
            $table->enum('type_of_donor', ['community', 'private', 'employee', 'network_office_agency']);
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            
            $table->foreign('User_ID')->references('User_ID')->on('users')->onDelete('cascade');
        });

        // Medical History Answers
        Schema::create('medical_history_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('health_screening_id');
            $table->integer('question_number');
            $table->enum('answer', ['yes', 'no']);
            $table->text('additional_info')->nullable();
            $table->timestamps();
            $table->foreign('health_screening_id')->references('Health_Screening_ID')->on('health_screenings')->onDelete('cascade');
        });

        // Sexual History Answers
        Schema::create('sexual_history_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('health_screening_id');
            $table->integer('question_number');
            $table->enum('answer', ['yes', 'no']);
            $table->text('additional_info')->nullable();
            $table->timestamps();
            $table->foreign('health_screening_id')->references('Health_Screening_ID')->on('health_screenings')->onDelete('cascade');
        });

        // Donor's Infant Answers
        Schema::create('donor_infant_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('health_screening_id');
            $table->integer('question_number');
            $table->enum('answer', ['yes', 'no']);
            $table->text('additional_info')->nullable();
            $table->timestamps();
            $table->foreign('health_screening_id')->references('Health_Screening_ID')->on('health_screenings')->onDelete('cascade');
        });

        // Notifications table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('User_ID')->nullable();
            $table->string('type'); // 'health_screening_submitted', 'health_screening_result'
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->foreign('User_ID')->references('User_ID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('donor_infant_answers');
        Schema::dropIfExists('sexual_history_answers');
        Schema::dropIfExists('medical_history_answers');
        Schema::dropIfExists('health_screenings');
    }
};
