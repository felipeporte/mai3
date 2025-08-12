<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Athlete extends Model
{
    protected $fillable = [
        'name',
        'birth_date',
        'tutor',
    ];
    public function tutor()
    {
        return $this->belongsTo(Tutor::class, 'tutor_id');
    }
    public function disciplines()
    {
        return $this->belongsToMany(Discipline::class)
            ->using(AthleteDiscipline::class)
            ->withPivot(['price', 'status', 'period'])
            ->withTimestamps();
    }
    public function debts()
    {
        return $this->hasMany(AthleteDiscipline::class);
    }
}
