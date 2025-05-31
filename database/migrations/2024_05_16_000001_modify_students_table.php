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
        Schema::table('students', function (Blueprint $table) {
            // First rename the name column to first_name
            $table->renameColumn('name', 'first_name');
            
            // Then add last_name column
            $table->string('last_name')->after('first_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Combine first_name and last_name back into name
            $table->renameColumn('first_name', 'name');
            $table->dropColumn('last_name');
        });
    }
}; 