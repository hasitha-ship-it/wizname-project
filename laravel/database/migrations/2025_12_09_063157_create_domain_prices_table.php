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
        Schema::create('domain_prices', function (Blueprint $table) {
            $table->id();
            $table->string('tld', 50)->unique()->comment('Domain extension without dot, e.g., com, org');
            $table->decimal('registration_price', 8, 2)->default(0)->comment('Registration price in USD');
            $table->decimal('renewal_price', 8, 2)->default(0)->comment('Renewal price in USD');
            $table->decimal('icann_fee', 8, 2)->default(0)->comment('ICANN fee in USD');
            $table->string('category', 50)->default('general')->comment('Category: popular, country, new_gtld, premium');
            $table->integer('sort_order')->default(999)->comment('Display order, lower numbers first');
            $table->boolean('is_active')->default(true)->comment('Is this TLD available for purchase');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('category');
            $table->index('sort_order');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domain_prices');
    }
};
