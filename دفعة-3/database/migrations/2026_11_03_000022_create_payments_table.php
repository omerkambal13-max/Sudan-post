<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->restrictOnDelete();
            $table->string('receipt_number', 50)->unique();
            $table->decimal('amount', 12, 2);
            $table->char('currency_code', 3)->default('SDG');
            $table->string('method', 30)->default('cash');
            $table->string('status', 30)->default('collected')->index();
            $table->timestamp('collected_at')->nullable();
            $table->foreignId('collected_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('external_reference')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('reversed_payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->timestamps();
            $table->index(['shipment_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
