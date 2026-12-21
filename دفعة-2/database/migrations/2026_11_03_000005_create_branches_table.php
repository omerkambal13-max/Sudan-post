<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained()->restrictOnDelete();
            $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name_ar', 160);
            $table->string('name_en', 160)->nullable();
            $table->string('branch_type', 30)->default('branch');
            $table->string('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->json('working_hours')->nullable();
            $table->boolean('is_demo')->default(true)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(['state_id', 'city_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
