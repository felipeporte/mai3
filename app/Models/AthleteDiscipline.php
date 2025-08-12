<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AthleteDiscipline extends Pivot
{
    protected $table = 'athlete_discipline';
    public $incrementing = true;
    protected $primaryKey = 'id';

    protected $fillable = [
        'athlete_id',
        'discipline_id',
        'price',
        'status',
        'period',
    ];
    protected $casts = [
        'price' => 'float',
        'status' => 'string',
        'period' => 'date',
    ];
}
