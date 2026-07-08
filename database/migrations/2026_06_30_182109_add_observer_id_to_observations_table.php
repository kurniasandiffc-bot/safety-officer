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
        Schema::table('observations', function (Blueprint $table) {

            $table->foreignId('observer_id')
                ->nullable()
                ->after('observer')
                ->constrained('employees')
                ->nullOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('observations', function (Blueprint $table) {

            $table->dropForeign(['observer_id']);
            $table->dropColumn('observer_id');

        });
    }
};
