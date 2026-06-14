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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');   // delete student if user deleted
        $table->string('roll_number')->unique();  // e.g. SMS-2026-001
        $table->string('phone')->nullable();
        $table->date('date_of_birth')->nullable();
        $table->string('address')->nullable();
        $table->enum('gender', ['male', 'female', 'other']);
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
