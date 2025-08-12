<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DebtByTutor extends Component
{
   public array $coaches = [];  // Lista de coaches id y name
    public array $stats   = [];  // Mapa tutorName => [ coachId => unpaid_sum ]

    public function mount()
    {
        // 1) Cargo todos los coaches ordenados por nombre
        $this->coaches = DB::table('coaches')
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->toArray();

        // 2) Obtengo deudas pendientes agrupadas por tutor y coach
        $rows = DB::table('athlete_discipline')
            ->join('athletes',    'athlete_discipline.athlete_id',    '=', 'athletes.id')
            ->join('tutor',       'athletes.tutor_id',               '=', 'tutor.id')
            ->join('disciplines', 'athlete_discipline.discipline_id', '=', 'disciplines.id')
            ->join('coaches',     'disciplines.coach_id',             '=', 'coaches.id')
            ->select(
                'tutor.id as tutor_id',
                'tutor.name as tutor_name',
                'coaches.id as coach_id',
                DB::raw("SUM(CASE WHEN athlete_discipline.status = 'unpaid' AND athlete_discipline.price IS NOT NULL THEN athlete_discipline.price ELSE 0 END) as unpaid_sum")
            )
            ->groupBy('tutor.id','tutor.name', 'coaches.id')
            ->having('unpaid_sum', '>', 0)
            ->orderBy('tutor.name')
            ->orderBy('coaches.name')
            ->get();

        // 3) Construyo $stats[tutorName][coachId] = unpaid_sum
   $stats = [];
        foreach ($rows as $row) {
            $tid = $row->tutor_id;
            if (!isset($stats[$tid])) {
                $stats[$tid] = [
                    'name'  => $row->tutor_name,
                    'debts' => [],
                ];
            }
            $stats[$tid]['debts'][$row->coach_id] = (float) $row->unpaid_sum;
        }

        $this->stats = $stats;
    }

    public function render()
    {
        return view('livewire.dashboard.debt-by-tutor', [
            'coaches' => $this->coaches,
            'stats'   => $this->stats,
        ]);
    }
}
