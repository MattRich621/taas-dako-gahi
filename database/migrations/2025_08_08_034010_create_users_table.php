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
        Schema::create('users', function (Blueprint $table) {
            $table->id('User_ID');
            $table->string('Contact_Number');
            $table->string('Full_Name');
            $table->integer('Age');
            $table->text('Address');
            $table->enum('User_Type', ['donor', 'recipient', 'both']);
            $table->string('Password');
            $table->date('Date_Of_Birth');
            $table->enum('Sex', ['Male', 'Female']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
