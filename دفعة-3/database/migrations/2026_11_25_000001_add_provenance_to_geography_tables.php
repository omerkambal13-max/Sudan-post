<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('states', function (Blueprint $table) {
            $table->string('source_reference', 500)->nullable();
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->boolean('is_demo')->nullable()->default(null);
            $table->string('source_reference', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn(['is_demo', 'source_reference']);
        });

        Schema::table('states', function (Blueprint $table) {
            $table->dropColumn('source_reference');
        });
    }
};
