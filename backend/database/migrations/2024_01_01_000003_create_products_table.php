<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trader_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->json('title');
            $table->json('description')->nullable();
            $table->decimal('base_price', 15, 2);
            $table->decimal('margin_percentage', 5, 2)->default(0);
            $table->decimal('final_price', 15, 2)->default(0);
            $table->string('currency', 10)->default('USD');
            $table->unsignedInteger('moq')->default(1);
            $table->json('unit');
            $table->json('specifications')->nullable();
            $table->string('origin_country')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('trader_id');
            $table->index('category_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
