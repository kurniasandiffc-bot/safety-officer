<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionHistory extends Model
{
    protected $fillable = [
        'inspection_id',
        'user_id',
        'pic_id',
        'status',
        'action',
        'remarks',
        'action_date',
    ];

    protected $casts = [
        'action_date' => 'datetime',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}