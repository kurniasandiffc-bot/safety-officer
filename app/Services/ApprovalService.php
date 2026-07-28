<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\Inspection;
use App\Models\Observation;

class ApprovalService
{
    /*
    |--------------------------------------------------------------------------
    | CREATE APPROVAL
    |--------------------------------------------------------------------------
    */

    public static function createForInspection(Inspection $inspection): void
    {
        self::createWorkflow(
            Inspection::class,
            $inspection->id
        );
    }

    public static function createForObservation(Observation $observation): void
    {
        self::createWorkflow(
            Observation::class,
            $observation->id
        );
    }

    /**
     * Membuat workflow approval:
     * Level 1 = SHE Officer
     * Level 2 = PJO
     */
    protected static function createWorkflow(string $type, int $id): void
    {
        // ==========================
        // LEVEL 1 - SHE OFFICER
        // ==========================
        Approval::create([
            'approvable_type' => $type,
            'approvable_id'   => $id,
            'level'           => 1,
            'role'            => 'SHE Officer',
            'approver_id'     => 2, // Ganti dengan ID User SHE
            'status'          => 'Pending',
        ]);

        // ==========================
        // LEVEL 2 - PJO
        // ==========================
        Approval::create([
            'approvable_type' => $type,
            'approvable_id'   => $id,
            'level'           => 2,
            'role'            => 'PJO',
            'approver_id'     => 3, // Ganti dengan ID User PJO
            'status' => 'Pending',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE
    |--------------------------------------------------------------------------
    */

    public static function approve(Approval $approval, ?string $remarks = null): void
    {
        $approval->update([
            'status'      => 'Approved',
            'remarks'     => $remarks,
            'approved_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Jika SHE Officer approve,
        | aktifkan approval PJO
        |--------------------------------------------------------------------------
        */

        if ($approval->level == 1) {

            Approval::where('approvable_type', $approval->approvable_type)
                ->where('approvable_id', $approval->approvable_id)
                ->where('level', 2)
                ->update([
                    'status' => 'Pending',
                ]);

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Jika PJO approve,
        | update status dokumen menjadi Closed
        |--------------------------------------------------------------------------
        */

        if ($approval->level == 2) {

            $model = $approval->approvable;

            if ($model) {

                $model->update([
                    'status' => 'Closed',
                ]);

            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT
    |--------------------------------------------------------------------------
    */

    public static function reject(Approval $approval, ?string $remarks = null): void
    {
        $approval->update([
            'status'      => 'Rejected',
            'remarks'     => $remarks,
            'approved_at' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Jika salah satu reject,
        | maka dokumen ikut Reject/Open
        |--------------------------------------------------------------------------
        */

        $model = $approval->approvable;

        if ($model) {

            $model->update([
                'status' => 'Open',
            ]);

        }
    }
}