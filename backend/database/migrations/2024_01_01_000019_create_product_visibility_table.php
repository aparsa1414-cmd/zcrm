<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * product_visibility: Controls which traders can see which products.
     * If no rows exist for a product → visible to ALL traders (default).
     * If rows exist → only those specific traders can see it.
     * Admin can also restrict by trader_segment (e.g. a named group).
     */
    public function up(): void
    {
        // Trader segments (e.g. "electronics buyers", "MENA region")
        Schema::create('trader_segments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Many-to-many: traders can belong to multiple segments
        Schema::create('trader_segment_members', function (Blueprint $table) {
            $table->foreignId('trader_segment_id')->constrained('trader_segments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['trader_segment_id', 'user_id']);
            $table->timestamps();
        });

        // Per-product visibility rules
        Schema::create('product_visibility', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            // Either a specific trader OR a segment (not both required)
            $table->foreignId('trader_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('trader_segment_id')->nullable()->constrained('trader_segments')->cascadeOnDelete();
            $table->timestamps();

            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_visibility');
        Schema::dropIfExists('trader_segment_members');
        Schema::dropIfExists('trader_segments');
    }
};
