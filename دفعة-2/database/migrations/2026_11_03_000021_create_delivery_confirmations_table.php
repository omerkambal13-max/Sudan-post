<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_task_id')->unique()->constrained()->restrictOnDelete();
            $table->string('recipient_name', 160);
            $table->string('recipient_relation', 80)->nullable();
            $table->string('verification_method', 40);
            $table->timestamp('otp_verified_at')->nullable();
            $table->string('proof_file_path')->nullable();
            $table->timestamp('delivered_at')->useCurrent();
            $table->foreignId('confirmed_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_confirmations');
    }
};
