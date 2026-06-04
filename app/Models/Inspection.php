<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'nomor',
        'tanggal',
        'lokasi',
        'kategori',
        'temuan',
        'foto',
        'status',
        'pic',
        'due_date',

        // Close Out
        'corrective_action',
        'closeout_photo',
        'closed_date'
    ];
}