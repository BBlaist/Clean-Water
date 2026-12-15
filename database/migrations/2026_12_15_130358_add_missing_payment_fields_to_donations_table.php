<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (! Schema::hasColumn('donations', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }

            if (! Schema::hasColumn('donations', 'payment_reference')) {
                $table->string('payment_reference')->nullable()->unique();
            }

            if (! Schema::hasColumn('donations', 'payment_method')) {
                $table->string('payment_method')->nullable();
            }

            if (! Schema::hasColumn('donations', 'bank_name')) {
                $table->string('bank_name')->nullable();
            }

            if (! Schema::hasColumn('donations', 'subscription_id')) {
                $table->foreignId('subscription_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        throw new RuntimeException('These columns may predate this repair and contain payment data. Use a new migration to change them.');
    }
};
