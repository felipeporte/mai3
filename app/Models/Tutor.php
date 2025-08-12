<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tutor extends Model
{
    protected $table = 'tutor';
    protected $fillable = [
        'name',
        'dni',
    ];

    public function athletes()
    {
        return $this->hasMany(Athlete::class, 'tutor_id');
    }
    public function clubDebts()
    {
        return $this->hasMany(ClubDebt::class, 'tutor_id');
    }
}
