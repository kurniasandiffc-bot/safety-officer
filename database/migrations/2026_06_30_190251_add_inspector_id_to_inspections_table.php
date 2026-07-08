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
        Schema::table('inspections', function (Blueprint $table) {

            $table->foreignId('inspector_id')
                ->nullable()
                ->after('department_id')
                ->constrained('employees')
                ->nullOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {

            $table->dropForeign(['inspector_id']);
            $table->dropColumn('inspector_id');

        });
    }
};
