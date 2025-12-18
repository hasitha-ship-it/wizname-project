<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hosting_plans', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['shared', 'dedicated']);
            $table->string('name');
            $table->decimal('monthly_price', 10, 2);
            $table->decimal('yearly_price', 10, 2)->nullable();
            
            // Shared hosting specific fields
            $table->string('ssd_storage')->nullable();
            $table->string('bandwidth')->nullable();
            $table->string('websites')->nullable();
            $table->boolean('free_ssl')->default(false);
            $table->boolean('daily_backup')->default(false);
            $table->boolean('priority_support')->default(false);
            
            // Dedicated hosting specific fields
            $table->string('ram')->nullable();
            $table->string('storage')->nullable();
            
            // Common fields
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hosting_plans');
    }
};
