<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdinaryPeriod extends Model
{
    protected $table = 'ordinary_periods';
    protected $primaryKey = 'ordinary_p_id';

    protected $fillable = [
        'start_date',
        'start_time',
        'end_date',
        'end_time',
        'is_active',
        'is_extemporaneous',
        'manager_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_extemporaneous' => 'boolean',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}