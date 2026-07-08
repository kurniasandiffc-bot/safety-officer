<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    protected static function booted(): void
    {
        static::creating(function ($observation) {

            if (empty($observation->nomor)) {

                $last = self::latest()->first();

                $number = $last ? $last->id + 1 : 1;

                $observation->nomor = 'OBS-' . date('Y') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
            }

            if (empty($observation->status)) {
                $observation->status = 'Open';
            }
        });
    }
}