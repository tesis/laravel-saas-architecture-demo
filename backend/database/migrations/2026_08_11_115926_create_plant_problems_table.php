<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plant_problems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('garden_planting_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->string('status')->default('pending');
            $table->string('provider_name')->nullable();
            // Raw, normalized top-3 suggestions from the provider — never
            // overwritten once a human confirms/corrects (see confirmed_type).
            $table->json('provider_suggestions')->nullable();
            $table->string('confirmed_type')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plant_problems');
    }
};
