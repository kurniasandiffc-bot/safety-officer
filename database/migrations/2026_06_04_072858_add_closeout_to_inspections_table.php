<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspections', function (Blueprint $table) {

            $table->text('corrective_action')->nullable();

            $table->string('closeout_photo')->nullable();

            $table->date('closed_date')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('inspections', function (Blueprint $table) {

            $table->dropColumn([
                'corrective_action',
                'closeout_photo',
                'closed_date'
            ]);

        });
    }
};