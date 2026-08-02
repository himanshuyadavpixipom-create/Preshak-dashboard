<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            // Only set for premium_due reminders: soft (T-7, SMS), mid (T-3, WhatsApp), final (T-0, configurable channel).
            // Null for all other reminder types (birthday, anniversary, festival, custom).
            $table->enum('escalation_step', ['soft', 'mid', 'final'])->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->dropColumn('escalation_step');
        });
    }
};
