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
        Schema::table('cart', function (Blueprint $table) {
            $table->string('hosting_type')->nullable()->after('tld'); // shared, dedicated, vps
            $table->string('hosting_plan')->nullable()->after('hosting_type'); // plan name
            $table->decimal('hosting_price', 10, 2)->nullable()->after('hosting_plan'); // monthly price
            $table->integer('registration_years')->default(1)->after('price'); // registration period
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart', function (Blueprint $table) {
            $table->dropColumn(['hosting_type', 'hosting_plan', 'hosting_price', 'registration_years']);
        });
    }
};
