<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('observations', function (Blueprint $table) {

            $table->id();

            $table->string('nomor')->nullable();

            $table->date('tanggal');

            $table->string('observer');

            $table->string('nama_pekerja');

            $table->string('departemen');

            $table->enum('kategori', [
                'Safe Act',
                'Unsafe Act'
            ]);

            $table->text('deskripsi');

            $table->text('tindakan')->nullable();

            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observations');
    }
};
