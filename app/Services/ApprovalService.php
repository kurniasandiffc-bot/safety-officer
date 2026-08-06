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

    /*
    |--------------------------------------------------------------------------
    | CREATE WORKFLOW
    |--------------------------------------------------------------------------
    */

    protected static function createWorkflow(
        string $type,
        int $id
    ): void {

        /*
        |--------------------------------------------------------------------------
        | LEVEL 1 - SHE OFFICER
        |--------------------------------------------------------------------------
        */

        Approval::create([
            'approvable_type' => $type,
            'approvable_id'   => $id,
            'level'           => 1,
            'role'            => 'SHE Officer',
            'approver_id'     => 2,
            'status'          => 'Pending',
        ]);

        /*
        |--------------------------------------------------------------------------
        | LEVEL 2 - PJO
        |--------------------------------------------------------------------------
        */

        Approval::create([
            'approvable_type' => $type,
            'approvable_id'   => $id,
            'level'           => 2,
            'role'            => 'PJO',
            'approver_id'     => 3,
            'status'          => 'Pending',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE
    |--------------------------------------------------------------------------
    */

    public static function approve(
        Approval $approval,
        ?string $remarks = null
    ): void {

        /*
        |--------------------------------------------------------------------------
        | CEK USER
        |--------------------------------------------------------------------------
        */

        if ((int) $approval->approver_id !== (int) auth()->id()) {

            abort(
                403,
                'Anda tidak memiliki hak untuk memproses approval ini.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HARUS PENDING
        |--------------------------------------------------------------------------
        */

        if ($approval->status !== 'Pending') {

            abort(
                400,
                'Approval ini sudah diproses.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LEVEL 2 HARUS MENUNGGU LEVEL 1
        |--------------------------------------------------------------------------
        */

        if ((int) $approval->level === 2) {

            $level1 = Approval::where(
                'approvable_type',
                $approval->approvable_type
            )
                ->where(
                    'approvable_id',
                    $approval->approvable_id
                )
                ->where('level', 1)
                ->first();

            if (!$level1 || $level1->status !== 'Approved') {

                abort(
                    400,
                    'Approval Level 1 belum disetujui.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | APPROVE
        |--------------------------------------------------------------------------
        */

        $approval->update([
            'status'      => 'Approved',
            'remarks'     => $remarks,
            'approved_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | LEVEL 1 APPROVED
        |--------------------------------------------------------------------------
        |
        | Level 2 tetap Pending.
        | Tetapi sekarang Level 2 sudah aktif.
        |
        */

        if ((int) $approval->level === 1) {

            Approval::where(
                'approvable_type',
                $approval->approvable_type
            )
                ->where(
                    'approvable_id',
                    $approval->approvable_id
                )
                ->where('level', 2)
                ->update([
                    'status' => 'Pending',
                ]);

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | LEVEL 2 APPROVED
        |--------------------------------------------------------------------------
        |
        | Semua approval sudah selesai.
        | Dokumen menjadi Closed.
        |
        */

        if ((int) $approval->level === 2) {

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

    public static function reject(
        Approval $approval,
        ?string $remarks = null
    ): void {

        /*
        |--------------------------------------------------------------------------
        | CEK USER
        |--------------------------------------------------------------------------
        */

        if ((int) $approval->approver_id !== (int) auth()->id()) {

            abort(
                403,
                'Anda tidak memiliki hak untuk memproses approval ini.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HARUS PENDING
        |--------------------------------------------------------------------------
        */

        if ($approval->status !== 'Pending') {

            abort(
                400,
                'Approval ini sudah diproses.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LEVEL 2 HARUS MENUNGGU LEVEL 1
        |--------------------------------------------------------------------------
        */

        if ((int) $approval->level === 2) {

            $level1 = Approval::where(
                'approvable_type',
                $approval->approvable_type
            )
                ->where(
                    'approvable_id',
                    $approval->approvable_id
                )
                ->where('level', 1)
                ->first();

            if (!$level1 || $level1->status !== 'Approved') {

                abort(
                    400,
                    'Approval Level 1 belum disetujui.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | REJECT
        |--------------------------------------------------------------------------
        */

        $approval->update([
            'status'      => 'Rejected',
            'remarks'     => $remarks,
            'approved_at' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | DOKUMEN KEMBALI OPEN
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