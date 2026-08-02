<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->date('due_date'); // the premium/payment due cycle this record tracks
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('status')->default('pending'); // pending, paid, overdue
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_records');
    }
};
