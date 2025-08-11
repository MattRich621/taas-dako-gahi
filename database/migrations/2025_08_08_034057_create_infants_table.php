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
        Schema::create('infants', function (Blueprint $table) {
            $table->id('Infant_ID');
            $table->string('Full_Name');
            $table->enum('Sex', ['Male', 'Female']);
            $table->date('Date_Of_Birth');
            $table->integer('Age');
            $table->decimal('Birthweight', 5, 2); // Assuming birthweight in kg with 2 decimal places
            $table->unsignedBigInteger('User_ID');
            $table->timestamps();
            
            $table->foreign('User_ID')->references('User_ID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('infants');
    }
};
