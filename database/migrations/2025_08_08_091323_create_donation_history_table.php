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
        Schema::create('donation_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('User_ID');
            $table->enum('donation_type', ['walk_in', 'home_collection']);
            $table->integer('number_of_bags')->nullable();
            $table->decimal('total_volume', 8, 2)->nullable(); // in ml, nullable for walk-in donations
            $table->date('donation_date');
            $table->time('donation_time');
            $table->string('pickup_address')->nullable();
            $table->enum('status', ['pending', 'approved', 'completed', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->foreign('User_ID')->references('User_ID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_history');
    }
};
