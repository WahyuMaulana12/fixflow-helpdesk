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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_number')->unique(); // Format otomatis: HD-2026-001
        $table->string('requester_name');
        $table->string('requester_email')->nullable();
        $table->foreignId('department_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->string('subject');
        $table->text('description');
        $table->string('attachment')->nullable();
        $table->string('priority')->default('medium'); // low, medium, high, urgent
        $table->string('status')->default('open'); // open, in_progress, resolved, closed
        $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
