<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_requests', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('service_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('origin_branch_id')->nullable()->constrained('branches')->restrictOnDelete();
            $table->foreignId('destination_branch_id')->nullable()->constrained('branches')->restrictOnDelete();
            $table->string('sender_name', 160);
            $table->string('sender_phone', 30);
            $table->string('sender_email')->nullable();
            $table->foreignId('sender_state_id')->nullable()->constrained('states')->restrictOnDelete();
            $table->foreignId('sender_city_id')->nullable()->constrained('cities')->restrictOnDelete();
            $table->string('sender_address');
            $table->string('receiver_name', 160);
            $table->string('receiver_phone', 30);
            $table->string('receiver_email')->nullable();
            $table->foreignId('receiver_state_id')->nullable()->constrained('states')->restrictOnDelete();
            $table->foreignId('receiver_city_id')->nullable()->constrained('cities')->restrictOnDelete();
            $table->string('receiver_address');
            $table->text('contents_description');
            $table->string('content_category', 80)->nullable();
            $table->decimal('declared_weight', 10, 3);
            $table->json('dimensions')->nullable();
            $table->unsignedSmallInteger('pieces_count')->default(1);
            $table->decimal('estimated_amount', 12, 2)->nullable();
            $table->char('currency_code', 3)->default('SDG');
            $table->string('status', 30)->default('pending_review')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->index(['customer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_requests');
    }
};
