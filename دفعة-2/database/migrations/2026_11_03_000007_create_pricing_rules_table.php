<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('origin_state_id')->nullable()->constrained('states')->restrictOnDelete();
            $table->foreignId('destination_state_id')->nullable()->constrained('states')->restrictOnDelete();
            $table->decimal('min_weight_kg', 10, 3)->default(0);
            $table->decimal('max_weight_kg', 10, 3);
            $table->decimal('base_fee', 12, 2);
            $table->decimal('fee_per_extra_kg', 12, 2)->default(0);
            $table->char('currency_code', 3)->default('SDG');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->index(
                ['service_type_id', 'origin_state_id', 'destination_state_id'],
                'pricing_rules_route_idx'
            );
            $table->index(['effective_from', 'effective_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
