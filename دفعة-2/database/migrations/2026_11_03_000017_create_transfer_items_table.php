<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained('shipment_transfers')->restrictOnDelete();
            $table->foreignId('shipment_id')->constrained()->restrictOnDelete();
            $table->string('item_status', 30)->default('pending')->index();
            $table->timestamp('scanned_out_at')->nullable();
            $table->timestamp('scanned_in_at')->nullable();
            $table->text('discrepancy_note')->nullable();
            $table->timestamps();
            $table->unique(['transfer_id', 'shipment_id']);
            $table->index(['shipment_id', 'item_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer_items');
    }
};
