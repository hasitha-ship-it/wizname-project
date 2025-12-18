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
            // Rename 'name' column to 'username' and make it unique
            $table->renameColumn('name', 'username');
        });
        
        Schema::table('users', function (Blueprint $table) {
            // Add unique constraint
            $table->unique('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove unique constraint
            $table->dropUnique(['username']);
        });
        
        Schema::table('users', function (Blueprint $table) {
            // Rename back to 'name'
            $table->renameColumn('username', 'name');
        });
    }
};
