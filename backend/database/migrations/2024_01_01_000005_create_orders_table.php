<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trader_id')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['purchase', 'free_request'])->default('purchase');
            $table->enum('status', ['pending', 'processing', 'paid', 'shipped', 'completed', 'cancelled', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->text('admin_response')->nullable();
            $table->date('preferred_delivery_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('trader_id');
            $table->index('status');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
