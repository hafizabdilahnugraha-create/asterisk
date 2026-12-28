<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('courses', 'wa_group_link')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->string('wa_group_link')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('courses', 'wa_group_link')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('wa_group_link');
            });
        }
    }
};
