<?php

namespace App\Models;

use App\Services\ApprovalService;
use App\Services\InspectionWorkflowService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Inspection extends Model
{
    protected $fillable = [
        'nomor',
        'tanggal',
        'department_id',
        'inspector_id',
        'pic_id',
        'lokasi',
        'kategori',
        'temuan',
        'foto',
        'status',
        'due_date',
        'corrective_action',
        'closeout_photo',
        'closed_date',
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

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'inspector_id');
    }

    public function picEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'pic_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(InspectionHistory::class)
            ->latest('action_date');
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
        /**
         * Sebelum data dibuat
         */
        static::creating(function ($inspection) {

            if (empty($inspection->nomor)) {

                $year = now()->year;

                $lastInspection = self::whereYear('created_at', $year)
                    ->latest('id')
                    ->first();

                $nextNumber = 1;

                if (
                    $lastInspection &&
                    preg_match('/INS-\d{4}-(\d+)/', $lastInspection->nomor, $matches)
                ) {
                    $nextNumber = (int) $matches[1] + 1;
                }

                $inspection->nomor = sprintf(
                    'INS-%s-%04d',
                    $year,
                    $nextNumber
                );
            }

            if (empty($inspection->status)) {
                $inspection->status = 'Open';
            }
        });

        /**
         * Setelah inspection berhasil dibuat
         */
        static::created(function ($inspection) {

            // History pertama
            InspectionWorkflowService::created($inspection);

            // Approval pertama
            ApprovalService::createForInspection($inspection);

        });

        /**
         * Setelah inspection diupdate
         */
        static::updated(function ($inspection) {

            /**
             * Status berubah
             */
            if ($inspection->wasChanged('status')) {

                InspectionWorkflowService::statusChanged(
                    $inspection,
                    $inspection->getOriginal('status'),
                    $inspection->status
                );
            }

            /**
             * PIC berubah
             */
            if ($inspection->wasChanged('pic_id')) {

                $oldPic = Employee::find(
                    $inspection->getOriginal('pic_id')
                );

                $newPic = Employee::find(
                    $inspection->pic_id
                );

                InspectionWorkflowService::picChanged(
                    $inspection,
                    $oldPic?->name ?? '-',
                    $newPic?->name ?? '-'
                );
            }

            /**
             * Closed
             */
            if (
                $inspection->wasChanged('status') &&
                $inspection->status === 'Closed'
            ) {
                InspectionWorkflowService::closed($inspection);
            }
        });
    }
}