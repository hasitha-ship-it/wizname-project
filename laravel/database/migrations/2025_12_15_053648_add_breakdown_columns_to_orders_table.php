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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('domain_cost', 10, 2)->default(0)->after('subtotal');
            $table->decimal('hosting_cost', 10, 2)->default(0)->after('domain_cost');
            $table->decimal('icann_fees', 10, 2)->default(0)->after('hosting_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['domain_cost', 'hosting_cost', 'icann_fees']);
        });
    }
};
