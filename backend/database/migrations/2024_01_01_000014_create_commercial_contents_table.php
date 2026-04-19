<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commercial_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained('service_requests')->cascadeOnDelete();
            $table->json('title');
            $table->json('content');
            $table->json('seo_keywords')->nullable();
            $table->enum('status', ['draft', 'review', 'approved'])->default('draft');
            $table->timestamps();

            $table->index('service_request_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commercial_contents');
    }
};
