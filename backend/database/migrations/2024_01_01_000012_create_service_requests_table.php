<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trader_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->enum('service_type', ['promotion', 'advertising', 'content_creation']);
            $table->enum('status', ['pending', 'reviewing', 'approved', 'in_progress', 'completed', 'rejected'])->default('pending');
            $table->json('request_details')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('trader_id');
            $table->index('status');
            $table->index('service_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
