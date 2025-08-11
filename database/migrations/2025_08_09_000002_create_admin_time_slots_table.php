<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_time_slots', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('time_slot');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->unique(['date', 'time_slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_time_slots');
    }
};
