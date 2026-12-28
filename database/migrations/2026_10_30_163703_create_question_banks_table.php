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
    Schema::create('questions', function (Blueprint $table) {
        $table->id();
        $table->unsignedInteger('number')->unique();
        $table->enum('category', ['TWK', 'TIU', 'TKP']);
        $table->string('sub_category')->nullable();
        $table->text('question_text');
        $table->string('question_image')->nullable();
        $table->json('options');
        $table->json('scores');
        $table->string('correct_answer', 1)->nullable();
        $table->text('explanation')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_banks');
    }
};
