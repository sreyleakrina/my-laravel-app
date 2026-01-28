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
        // database/migrations/xxxx_create_attendances_table.php
    Schema::create('attendances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users'); // ភ្ជាប់ទៅតារាង users 
    $table->date('date'); // កាលបរិច្ឆេទ (ឧទាហរណ៍៖ 2023-12-25) 
    $table->time('check_in')->nullable(); // ម៉ោងចូល (08:00:00) 
    $table->time('check_out')->nullable(); // ម៉ោងចេញ (17:00:00) 
    $table->enum('status', ['Present', 'Late', 'Permission'])->default('Present'); // ស្ថានភាព 
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
