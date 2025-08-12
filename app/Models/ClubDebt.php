<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClubDebt extends Model
{
    protected $table = 'club_debts';

    protected $fillable = [
        'tutor_id',
        'period',
        'amount',
        'status',
    ];

    protected $casts = [
        'period' => 'date',
        'amount' => 'integer',
        'status' => 'string',
    ];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class, 'tutor_id');
    }
}
