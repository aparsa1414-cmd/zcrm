<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trader_id')->constrained('users')->cascadeOnDelete();
            $table->enum('conversation_type', ['product', 'order', 'general'])->default('general');
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index('trader_id');
            $table->index('conversation_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
