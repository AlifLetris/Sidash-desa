<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rw',
        'area_name',
        'days',
        'time_slot',
        'waste_type',
        'officer_name',
        'status',
        'notes',
    ];
}
