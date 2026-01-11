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
        Schema::create('routine_task_logs', function (Blueprint $table) {
    $table->id();

    $table->foreignId('routine_task_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('user_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->date('activity_date'); // tanggal kegiatan
    $table->text('note')->nullable(); // catatan karyawan
    $table->text('admin_note')->nullable(); // catatan admin
    $table->foreignId('admin_id')->nullable()->constrained('users');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routine_task_logs');
    }
};
