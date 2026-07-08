<?php

namespace App\Services;

use App\Models\Inspection;
use App\Models\InspectionHistory;

class InspectionWorkflowService
{
    /**
     * Membuat history workflow inspection.
     */
    public static function log(
        Inspection $inspection,
        string $action,
        string $status,
        ?string $remarks = null
    ): void {

        InspectionHistory::create([

            'inspection_id' => $inspection->id,

            'user_id' => auth()->id(),

            'pic_id' => $inspection->pic_id,

            'action' => $action,

            'status' => $status,

            'remarks' => $remarks,

            'action_date' => now(),

        ]);
    }

    /**
     * Dipanggil saat inspection dibuat.
     */
    public static function created(Inspection $inspection): void
    {
        self::log(
            $inspection,
            'Inspection Created',
            'Open',
            'Inspection berhasil dibuat'
        );
    }

    /**
     * Dipanggil saat status berubah.
     */
    public static function statusChanged(
        Inspection $inspection,
        string $oldStatus,
        string $newStatus
    ): void {

        self::log(
            $inspection,
            'Status Changed',
            $newStatus,
            "Status berubah dari {$oldStatus} menjadi {$newStatus}"
        );
    }

    /**
     * Dipanggil saat PIC berubah.
     */
    public static function picChanged(
        Inspection $inspection,
        string $oldPic,
        string $newPic
    ): void {

        self::log(
            $inspection,
            'PIC Changed',
            $inspection->status,
            "PIC berubah dari {$oldPic} menjadi {$newPic}"
        );
    }

    /**
     * Dipanggil saat inspection ditutup.
     */
    public static function closed(Inspection $inspection): void
    {
        self::log(
            $inspection,
            'Inspection Closed',
            'Closed',
            'Inspection telah ditutup'
        );
    }
}