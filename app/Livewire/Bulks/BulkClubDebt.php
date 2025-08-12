<?php

namespace App\Livewire\Bulks;

use Livewire\Component;
use App\Models\Tutor;
use App\Models\ClubDebt;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BulkClubDebt extends Component
{
    /** Mes a generar (YYYY-MM) */
    public string $period;

    /** Monto fijo mensual */
    public int $amount;

    public function mount()
    {
        // Por defecto al mes actual
        $this->period = now()->format('Y-m');
        $this->amount = 3000;
    }

    public function generate()
    {
        $this->validate([
            'period' => 'required|date_format:Y-m',
            'amount' => 'required|integer|min:0',
        ]);

        // Primer día del mes
        $periodDate = Carbon::createFromFormat('Y-m', $this->period)
                            ->startOfMonth()
                            ->toDateString();

        DB::transaction(function() use ($periodDate) {
            // Prepara un array de inserts
            $now    = now();
            $tutors = Tutor::pluck('id');

            $rows = $tutors->map(fn($tutorId) => [
                'tutor_id'  => $tutorId,
                'period'    => $periodDate,
                'amount'    => $this->amount,
                'status'    => 'unpaid',
                'created_at'=> $now,
                'updated_at'=> $now,
            ])->toArray();

            // Ignora duplicados (unique tutor_id+period)
            foreach ($rows as $row) {
                ClubDebt::updateOrCreate(
                    ['tutor_id' => $row['tutor_id'], 'period' => $row['period']],
                    ['amount' => $row['amount'], 'status' => 'unpaid']
                );
            }
        });

        session()->flash('success', "Club debts generadas para " . count(Tutor::all()) . " apoderados en " . Carbon::parse($periodDate)->format('F Y'));
        $this->dispatch('debtsGenerated');
    }

    public function render()
    {
        return view('livewire.bulks.bulk-club-debt');
    }
}
