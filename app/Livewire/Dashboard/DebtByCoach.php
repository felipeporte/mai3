<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\DB;
use Livewire\Component;


class DebtByCoach extends Component
{
    public array $stats = [];
    
    public function mount()
    {
        $this->stats = DB::table('athlete_discipline')
            ->join('disciplines', 'athlete_discipline.discipline_id', '=', 'disciplines.id')
            ->join('coaches', 'disciplines.coach_id', '=', 'coaches.id')
            ->select(
                'coaches.id',
                'coaches.name as coach',
                DB::raw("SUM(CASE WHEN athlete_discipline.status = 'paid' AND athlete_discipline.price IS NOT NULL THEN athlete_discipline.price ELSE 0 END) as paid_sum"),
                DB::raw("SUM(CASE WHEN athlete_discipline.status = 'unpaid' AND athlete_discipline.price IS NOT NULL THEN athlete_discipline.price ELSE 0 END) as unpaid_sum"),
                DB::raw("COUNT(CASE WHEN athlete_discipline.status = 'paid' AND athlete_discipline.price IS NOT NULL THEN 1 END) as paid_count"),
                DB::raw("COUNT(CASE WHEN athlete_discipline.status = 'unpaid' AND athlete_discipline.price IS NOT NULL THEN 1 END) as unpaid_count")
            )
            ->groupBy('coaches.id', 'coaches.name')
            ->get()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.dashboard.debt-by-coach');
    }
}
