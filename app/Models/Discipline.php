<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discipline extends Model
{
    protected $fillable = ['name', 'price', 'coach_id'];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }
    public function athletes()
    {
        return $this->belongsToMany(Athlete::class)
            ->withPivot('id', 'price', 'start_date', 'end_date')
            ->using(AthleteDiscipline::class);
    }
}
