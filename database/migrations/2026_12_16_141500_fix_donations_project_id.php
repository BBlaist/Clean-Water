<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $legacy = Schema::hasColumn('donations', 'projects_id');
        $current = Schema::hasColumn('donations', 'project_id');

        if ($current && ! $legacy) {
            return;
        }

        if ($current || ! $legacy) {
            throw new RuntimeException(
                'Expected exactly one of donations.projects_id and donations.project_id. '
                .'Inspect the donations table before continuing.'
            );
        }

        // Preserve the project associated with every existing donation.
        Schema::table('donations', function (Blueprint $table): void {
            $table->renameColumn('projects_id', 'project_id');
        });
    }

    public function down(): void
    {
        // Fresh installations already used project_id, so a blind rename would break them.
        throw new RuntimeException('Use a new migration if a legacy application needs projects_id.');
    }
};
