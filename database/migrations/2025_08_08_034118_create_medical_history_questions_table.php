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
        Schema::create('medical_history_questions', function (Blueprint $table) {
            $table->id('MHQ_ID');
            $table->text('Question_1');
            $table->text('Question_2');
            $table->text('Question_3');
            $table->text('Question_4');
            $table->text('Question_5');
            $table->text('Question_6');
            $table->text('Question_7');
            $table->text('Question_8');
            $table->text('Question_9');
            $table->text('Question_10');
            $table->text('Question_11');
            $table->text('Question_12');
            $table->text('Question_13');
            $table->text('Question_14');
            $table->text('Question_15');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_history_questions');
    }
};
