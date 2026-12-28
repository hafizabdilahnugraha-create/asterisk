<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'payment_reference')) {
                $table->string('payment_reference')->nullable()->unique()->after('payment_method');
            }
            if (! Schema::hasColumn('transactions', 'payment_gateway')) {
                $table->string('payment_gateway', 30)->default('manual')->after('payment_reference');
            }
            if (! Schema::hasColumn('transactions', 'payment_amount')) {
                $table->unsignedBigInteger('payment_amount')->nullable()->after('payment_gateway');
            }
            if (! Schema::hasColumn('transactions', 'qr_string')) {
                $table->text('qr_string')->nullable()->after('payment_amount');
            }
            if (! Schema::hasColumn('transactions', 'qr_url')) {
                $table->text('qr_url')->nullable()->after('qr_string');
            }
            if (! Schema::hasColumn('transactions', 'payment_expires_at')) {
                $table->timestamp('payment_expires_at')->nullable()->after('qr_url');
            }
            if (! Schema::hasColumn('transactions', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_expires_at');
            }
        });

        // Pastikan kolom status mendukung nilai 'expired' (F-12 & F-13)
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $cols = array_filter([
                'payment_reference',
                'payment_gateway',
                'payment_amount',
                'qr_string',
                'qr_url',
                'payment_expires_at',
                'paid_at',
            ], fn ($col) => Schema::hasColumn('transactions', $col));

            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};