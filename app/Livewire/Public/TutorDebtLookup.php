<?php
// app/Http/Livewire/Public/TutorDebtLookup.php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Tutor;
use App\Models\ClubDebt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TutorDebtLookup extends Component
{
    public string $dni = '';
    public ?Tutor $tutor = null;
    public array $stats = [];
    public int $clubDebt = 0;  // Deuda fija del club

    protected array $rules = [
        'dni' => 'required|exists:tutor,dni',
    ];

    /**
     * Auto-formatea el RUT/DNI mientras el usuario escribe.
     */
    public function updatedDni(string $value): void
    {
        // Elimina todo menos dígitos y K/k
        $clean = preg_replace('/[^0-9kK]/', '', $value);
        if (strlen($clean) > 1) {
            $body = substr($clean, 0, -1);
            $dv   = strtoupper(substr($clean, -1));
            // Formatea miles con puntos
            $formattedBody = number_format((int) $body, 0, '', '.');
            $this->dni = $formattedBody . '-' . $dv;
        } else {
            $this->dni = $clean;
        }
    }

    public function loadDebts(): void
    {
        // Limpia formato para consulta en base de datos
        $clean = preg_replace('/[\.\-]/', '', $this->dni);

        // Valida existencia manualmente
        $tutor = Tutor::where(DB::raw("REPLACE(REPLACE(dni, '.', ''), '-', '')"), $clean)->first();
        if (! $tutor) {
            $this->addError('dni', 'El DNI no está registrado.');
            return;
        }
        $this->tutor = $tutor;

        // Deudas por coach
        $rows = DB::table('athlete_discipline')
            ->join('athletes',    'athlete_discipline.athlete_id',    '=', 'athletes.id')
            ->join('tutor',       'athletes.tutor_id',               '=', 'tutor.id')
            ->join('disciplines', 'athlete_discipline.discipline_id', '=', 'disciplines.id')
            ->join('coaches',     'disciplines.coach_id',             '=', 'coaches.id')
            ->select(
                'coaches.name as coach',
                DB::raw("SUM(CASE WHEN athlete_discipline.status = 'unpaid' THEN athlete_discipline.price ELSE 0 END) as unpaid_sum")
            )
            ->where('tutor.dni', $this->dni)
            ->groupBy('coaches.name')
            ->orderBy('coaches.name')
            ->get();

        $this->stats = $rows->toArray();

        // Deuda del club para este mes
        $period = Carbon::now()->startOfMonth()->toDateString();
        $club = ClubDebt::where('tutor_id', $tutor->id)
                         ->where('period', $period)
                         ->first();
        $this->clubDebt = ($club && $club->status === 'unpaid')
                         ? $club->amount
                         : 0;
    }

    public function render()
    {
        return view('livewire.public.tutor-debt-lookup', [
            'clubDebt' => $this->clubDebt,
        ]);
    }
}