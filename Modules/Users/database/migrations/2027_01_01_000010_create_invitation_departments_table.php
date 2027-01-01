<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_departments', function (Blueprint $table) {
            $table->foreignId('invitation_id')->constrained('employee_invitations')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->primary(['invitation_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_departments');
    }
};
