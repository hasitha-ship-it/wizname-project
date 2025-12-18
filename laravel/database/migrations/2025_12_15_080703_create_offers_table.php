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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade'); // Who sent the offer
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade'); // Domain owner
            $table->foreignId('hosting_id')->constrained('hostings')->onDelete('cascade'); // Domain reference
            $table->string('domain'); // Domain name
            $table->decimal('offer_price', 10, 2); // Offer amount
            $table->text('message')->nullable(); // Optional message
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending');
            $table->string('source')->default('wizname'); // wizname or sedo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
