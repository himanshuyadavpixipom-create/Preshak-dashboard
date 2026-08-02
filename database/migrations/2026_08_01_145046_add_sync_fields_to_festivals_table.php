<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('festivals', function (Blueprint $table) {
            // Identifies festivals auto-imported by `crm:sync-holidays` so re-syncing doesn't create duplicates.
            $table->string('source')->nullable()->after('category');
            $table->string('external_id')->nullable()->after('source');
            $table->unique(['source', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::table('festivals', function (Blueprint $table) {
            $table->dropUnique(['source', 'external_id']);
            $table->dropColumn(['source', 'external_id']);
        });
    }
};
