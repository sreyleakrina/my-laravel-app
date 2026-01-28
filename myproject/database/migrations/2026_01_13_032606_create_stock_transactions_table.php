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
        // database/migrations/xxxx_create_stock_transactions_table.php
    Schema::create('stock_transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained('products'); // នាឡិកាណាខ្លះ 
    $table->foreignId('user_id')->constrained('users'); // អ្នកធ្វើប្រតិបត្តិការ 
    $table->unsignedBigInteger('supplier_id')->nullable(); // សម្រាប់តែការទិញចូល (Stock In) 
    $table->enum('type', ['in', 'out', 'sale', 'return', 'broken']); // ប្រភេទប្រតិបត្តិការ 
    $table->integer('qty'); // ចំនួននាឡិកា 
    $table->date('date'); // ថ្ងៃខែដែលប្រតិបត្តិការ 
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
