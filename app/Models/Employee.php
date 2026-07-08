<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'nik',
        'name',
        'department_id',
        'position',
        'phone',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class, 'inspector_id');
    }

    public function observations(): HasMany
    {
        return $this->hasMany(Observation::class, 'observer_id');
    }

    public function assignedInspections(): HasMany
    {
        return $this->hasMany(Inspection::class, 'pic_id');
    }

    public function assignedObservations(): HasMany
    {
        return $this->hasMany(Observation::class, 'pic_id');
    }
}