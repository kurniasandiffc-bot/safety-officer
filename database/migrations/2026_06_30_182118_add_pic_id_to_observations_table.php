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

            $table->foreignId('pic_id')
                ->nullable()
                ->after('pic')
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

            $table->dropForeign(['pic_id']);
            $table->dropColumn('pic_id');

        });
    }
};