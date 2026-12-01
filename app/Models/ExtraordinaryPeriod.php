<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtraordinaryPeriod extends Model
{
    protected $table = 'extraordinary_periods';
    protected $primaryKey = 'extraordinary_p_id';

    protected $fillable = [
        'start_date',
        'start_time',
        'end_date',
        'end_time',
        'is_active',
        'register_by',
        'updated_by',
        'period',
        'start_application_date',
        'end_application_date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'register_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
