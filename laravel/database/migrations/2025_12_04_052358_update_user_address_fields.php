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
        Schema::table('users', function (Blueprint $table) {
            // Drop old billing_address field
            $table->dropColumn('billing_address');
            
            // Add new individual address fields
            $table->string('street_address')->nullable()->after('phone_number');
            $table->string('street_address_2')->nullable()->after('street_address');
            $table->string('city')->nullable()->after('street_address_2');
            $table->string('state')->nullable()->after('city');
            $table->string('postcode')->nullable()->after('state');
            $table->string('country')->nullable()->after('postcode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop new fields
            $table->dropColumn(['street_address', 'street_address_2', 'city', 'state', 'postcode', 'country']);
            
            // Restore old billing_address field
            $table->text('billing_address')->nullable()->after('phone_number');
        });
    }
};
