<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'organization_id')) {
                $table->dropConstrainedForeignId('organization_id');
            }

            if (!Schema::hasColumn('projects', 'description')) {
                $table->string('description')->default('');
            }

            if (!Schema::hasColumn('projects', 'location')) {
                $table->string('location')->default('');
            }
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Removed organization data cannot be restored.');
    }
};
