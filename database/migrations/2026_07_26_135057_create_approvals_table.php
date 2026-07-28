<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approvals', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Approval Target
            |--------------------------------------------------------------------------
            */

            $table->morphs('approvable');
            // Inspection atau Observation

            /*
            |--------------------------------------------------------------------------
            | Approval Flow
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('level')->default(1);

            $table->foreignId('approver_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected',
            ])->default('Pending');

            $table->text('remarks')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};