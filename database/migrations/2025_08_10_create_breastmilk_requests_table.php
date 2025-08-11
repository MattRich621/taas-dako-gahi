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
            $table->id();
            $table->unsignedBigInteger('User_ID');
            $table->string('recipient_name');
            $table->date('recipient_dob');
            $table->decimal('recipient_weight', 5, 2); // Weight in kg
            $table->string('contact_number', 20);
            $table->text('medical_condition');
            $table->integer('requested_volume'); // Volume in ml
            $table->date('needed_by_date');
            $table->string('prescription_image_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'declined', 'dispensed'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('dispensed_at')->nullable();
            $table->timestamps();
            
            $table->foreign('User_ID')->references('User_ID')->on('users')->onDelete('cascade');
            $table->index(['User_ID', 'status']);
            $table->index('created_at');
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
