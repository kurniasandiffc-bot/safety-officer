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

        $table->string('lokasi')->after('departemen');

        $table->string('klasifikasi')->after('kategori');

        $table->string('pic')->nullable()->after('tindakan');

        $table->date('due_date')->nullable()->after('pic');

        $table->enum('status', [
            'Open',
            'In Progress',
            'Waiting Verification',
            'Closed',
        ])->default('Open')->after('due_date');

        $table->date('closed_date')->nullable()->after('status');

        $table->string('foto_before')->nullable()->after('closed_date');

        $table->string('foto_after')->nullable()->after('foto_before');

    });
}
    public function down(): void
{
    Schema::table('observations', function (Blueprint $table) {

        $table->dropColumn([
            'lokasi',
            'klasifikasi',
            'pic',
            'due_date',
            'status',
            'closed_date',
            'foto_before',
            'foto_after',
        ]);

    });
}

};
