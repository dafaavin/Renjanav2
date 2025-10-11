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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId("category_id")
                ->nullable()
                ->references("id")
                ->on("product_categories")
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('product_name');
            $table->text('description');
            $table->string('image');
            $table->enum('type', ['individual', 'hampers', 'bundling']);
            $table->boolean('is_featured');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
