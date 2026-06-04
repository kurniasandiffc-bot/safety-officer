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
        Schema::create('inspections', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal');
    $table->string('lokasi');
    $table->string('kategori');
    $table->text('temuan');
    $table->string('foto')->nullable();
    $table->enum('status', ['Open', 'Close'])->default('Open');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
