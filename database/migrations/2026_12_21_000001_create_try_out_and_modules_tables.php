<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('try_out_questions')) {
            Schema::create('try_out_questions', function (Blueprint $table) {
                $table->id();$table->enum('category', ['TWK', 'TIU', 'TKP']);
                $table->text('question');$table->string('question_image')->nullable();
                $table->text('option_a');$table->text('option_b');
                $table->text('option_c');$table->text('option_d');
                $table->text('option_e');$table->char('correct_option', 1)->nullable();
                $table->unsignedTinyInteger('score_a')->default(0);$table->unsignedTinyInteger('score_b')->default(0);
                $table->unsignedTinyInteger('score_c')->default(0);$table->unsignedTinyInteger('score_d')->default(0);
                $table->unsignedTinyInteger('score_e')->default(0);$table->text('keyword')->nullable();
                $table->text('explanation')->nullable();$table->timestamps();
            });
        }

        if (! Schema::hasTable('try_out_attempts')) {
            Schema::create('try_out_attempts', function (Blueprint $table) {
                $table->id();$table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
                $table->string('participant_name');$table->string('participant_email');
                $table->string('mode', 10)->default('SKD'); // SKD, TWK, TIU, TKP$table->integer('score_twk')->default(0);
                $table->integer('score_tiu')->default(0);$table->integer('score_tkp')->default(0);
                $table->integer('total_score')->default(0);$table->boolean('is_passed')->default(false);
                $table->json('answers')->nullable();$table->integer('duration_seconds')->default(0);
                $table->timestamp('completed_at')->nullable();$table->timestamps();
            });
        }

        if (! Schema::hasTable('study_modules')) {
            Schema::create('study_modules', function (Blueprint $table) {
                $table->id();$table->string('title');
                $table->enum('category', ['SKD', 'TWK', 'TIU', 'TKP'])->default('SKD');$table->text('description')->nullable();
                $table->string('file_path')->nullable();$table->string('original_filename')->nullable();
                $table->string('external_url')->nullable();$table->boolean('is_free')->default(false);
                $table->unsignedInteger('download_count')->default(0);$table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_modules');
        Schema::dropIfExists('try_out_attempts');
        Schema::dropIfExists('try_out_questions');
    }
};