<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_merges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('target_ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('merged_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('merged_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_merges');
    }
};
