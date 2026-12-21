<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('tracking_number', 40)->unique();
            $table->foreignId('shipment_request_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('service_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('origin_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('destination_branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('current_branch_id')->nullable()->constrained('branches')->restrictOnDelete();
            $table->string('current_status', 40)->index();
            $table->string('sender_name', 160);
            $table->string('sender_phone', 30);
            $table->string('sender_email')->nullable();
            $table->string('sender_address');
            $table->string('receiver_name', 160);
            $table->string('receiver_phone', 30);
            $table->string('receiver_email')->nullable();
            $table->string('receiver_address');
            $table->text('contents_description');
            $table->string('content_category', 80)->nullable();
            $table->decimal('actual_weight', 10, 3);
            $table->json('dimensions')->nullable();
            $table->unsignedSmallInteger('pieces_count')->default(1);
            $table->decimal('base_fee', 12, 2)->default(0);
            $table->decimal('extra_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->char('currency_code', 3)->default('SDG');
            $table->string('payment_status', 30)->default('unpaid')->index();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['current_branch_id', 'current_status']);
            $table->index(['customer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
