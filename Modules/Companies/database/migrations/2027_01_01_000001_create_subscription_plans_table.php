<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('employee_limit');
            $table->unsignedInteger('monthly_ticket_limit');
            $table->unsignedInteger('attachment_limit_mb');
            $table->boolean('public_api_access')->default(false);
            $table->unsignedInteger('api_rate_limit')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
