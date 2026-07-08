<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspection_histories', function (Blueprint $table) {

            $table->string('action')->after('status');

            $table->foreignId('pic_id')
                ->nullable()
                ->after('action')
                ->constrained('employees')
                ->nullOnDelete();

            $table->timestamp('action_date')
                ->nullable()
                ->after('pic_id');

        });
    }

    public function down(): void
    {
        Schema::table('inspection_histories', function (Blueprint $table) {

            $table->dropForeign(['pic_id']);

            $table->dropColumn([
                'action',
                'pic_id',
                'action_date',
            ]);

        });
    }
};
