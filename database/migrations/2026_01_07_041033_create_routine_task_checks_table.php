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
    Schema::create('routine_task_checks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('routine_task_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->date('date');
        $table->boolean('is_checked')->default(false);
        $table->timestamp('checked_at')->nullable();
        $table->unique(['routine_task_id', 'user_id', 'date']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routine_task_checks');
    }
};
