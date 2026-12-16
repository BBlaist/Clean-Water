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
        Schema::table('receipts', function (Blueprint $table) {
            $table->foreignId('donation_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('project_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->dropUnique(['donation_id']);
            $table->dropForeign(['donation_id']);
            $table->dropColumn(['donation_id', 'project_name']);
        });
    }
};
