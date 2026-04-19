<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_request_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained('service_requests')->cascadeOnDelete();
            $table->string('language_code', 10);
            $table->timestamps();

            $table->unique(['service_request_id', 'language_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_languages');
    }
};
