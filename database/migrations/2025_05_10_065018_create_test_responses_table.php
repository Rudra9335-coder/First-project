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
        Schema::create('test_responses', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('candidate_id');
            $table->unsignedBigInteger('test_id');
            $table->integer('total_questions');
            $table->integer('attempted_questions');
            $table->integer('unattempted_questions');
            $table->integer('correct_answers');
            $table->integer('incorrect_answers');
            $table->timestamps();
    
            $table->foreign('candidate_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('test_id')->references('id')->on('tests')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_responses');
    }
};
