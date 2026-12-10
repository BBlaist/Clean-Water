<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $hasOrganizationForeignKey = collect(Schema::getForeignKeys('projects'))
                ->contains('columns', ['organization_id']);

            if ($hasOrganizationForeignKey) {
                $table->dropForeign(['organization_id']);
            }

            if (Schema::hasColumn('projects', 'organization_id')) {
                $table->dropColumn('organization_id');
            }

            if (! Schema::hasColumn('projects', 'description')) {
                $table->string('description')->default('');
            }

            if (! Schema::hasColumn('projects', 'location')) {
                $table->string('location')->default('');
            }
        });

        DB::table('projects')
            ->where('description', '')
            ->update(['description' => DB::raw('short_description')]);
    }

    public function down(): void
    {
        throw new RuntimeException('The old organization links cannot be restored by this migration.');
    }
};
