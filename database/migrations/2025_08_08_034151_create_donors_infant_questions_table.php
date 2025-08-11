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
        Schema::create('donors_infant_questions', function (Blueprint $table) {
            $table->id('DIQ_ID');
            $table->text('Question_1');
            $table->text('Question_2');
            $table->text('Question_3');
            $table->text('Question_4');
            $table->text('Question_5');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors_infant_questions');
    }
};
