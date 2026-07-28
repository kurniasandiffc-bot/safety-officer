<?php

namespace App\Models;

use App\Services\ApprovalService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Observation extends Model
{
    protected $fillable = [
        'nomor',
        'tanggal',
        'observer',
        'observer_id',
        'nama_pekerja',
        'departemen',
        'department_id',
        'lokasi',
        'kategori',
        'klasifikasi',
        'deskripsi',
        'tindakan',
        'pic',
        'pic_id',
        'due_date',
        'status',
        'closed_date',
        'foto_before',
        'foto_after',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'due_date' => 'date',
        'closed_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function observer(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'observer_id');
    }

    public function picEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'pic_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Approval Workflow
     */
    public function approvals(): MorphMany
    {
        return $this->morphMany(Approval::class, 'approvable');
    }

    /*
    |--------------------------------------------------------------------------
    | MODEL EVENTS
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::creating(function ($observation) {

            // Generate Nomor Observation
            if (empty($observation->nomor)) {

                $year = now()->year;

                $lastObservation = self::whereYear('created_at', $year)
                    ->latest('id')
                    ->first();

                $nextNumber = 1;

                if (
                    $lastObservation &&
                    preg_match('/OBS-\d{4}-(\d+)/', $lastObservation->nomor, $matches)
                ) {
                    $nextNumber = (int) $matches[1] + 1;
                }

                $observation->nomor = sprintf(
                    'OBS-%s-%04d',
                    $year,
                    $nextNumber
                );
            }

            // Default Status
            if (empty($observation->status)) {
                $observation->status = 'Open';
            }
        });

        /**
         * Setelah Observation berhasil dibuat
         */
        static::created(function ($observation) {

            ApprovalService::createForObservation($observation);

        });
    }
}