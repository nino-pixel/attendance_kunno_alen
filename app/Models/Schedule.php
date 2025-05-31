<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subject',
        'day',
        'time_in_start',
        'time_in_end',
        'time_out_start',
        'time_out_end',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'time_in_start' => 'datetime',
        'time_in_end' => 'datetime',
        'time_out_start' => 'datetime',
        'time_out_end' => 'datetime',
    ];

    public function setDayAttribute($value)
    {
        $this->attributes['day'] = strtolower($value);
    }

    public function getTimeInStartAttribute($value)
    {
        return Carbon::parse($value)->format('H:i:s');
    }

    public function getTimeInEndAttribute($value)
    {
        return Carbon::parse($value)->format('H:i:s');
    }

    public function getTimeOutStartAttribute($value)
    {
        return Carbon::parse($value)->format('H:i:s');
    }

    public function getTimeOutEndAttribute($value)
    {
        return Carbon::parse($value)->format('H:i:s');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
