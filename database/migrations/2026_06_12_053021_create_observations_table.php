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

            $table->foreignId('observer_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('department_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('nama_pekerja');

            $table->string('lokasi');

            $table->enum('kategori', [
                'Safe Act',
                'Unsafe Act',
            ]);

            $table->string('klasifikasi');

            $table->text('deskripsi');

            $table->text('tindakan')->nullable();

            $table->foreignId('pic_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->date('due_date')->nullable();

            $table->enum('status', [
                'Open',
                'In Progress',
                'Waiting Verification',
                'Closed',
            ])->default('Open');

            $table->date('closed_date')->nullable();

            $table->string('foto_before')->nullable();

            $table->string('foto_after')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observations');
    }
};