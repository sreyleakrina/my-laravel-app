<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('barcode')->nullable();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->unsignedBigInteger('supplier_id')->nullable();
                $table->decimal('cost_price', 10, 2);
                $table->decimal('sale_price', 10, 2);
                $table->integer('qty')->default(0);
                $table->string('image')->nullable();
                $table->timestamps();

                // foreign keys (optional)
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
                $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products'); // ✅ ត្រឹមត្រូវ
    }
};

