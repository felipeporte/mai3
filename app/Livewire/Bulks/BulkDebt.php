<?php

namespace App\Livewire\Bulks;

use Livewire\Component;
use App\Models\Discipline;
use App\Models\Athlete;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BulkDebt extends Component
{
    public $disciplines;
    public ?int    $discipline_id = null;
    public string $period        = '';
    public string $price         = '';

    public function mount()
    {
        // Cargo disciplinas con su coach
        $this->disciplines   = Discipline::with('coach')->get();
        $this->period        = now()->format('Y-m');        // mes actual
        $first               = $this->disciplines->first();
        $this->discipline_id = $first->id;
        $this->price         = (string) $first->price;
    }

    public function updatedDisciplineId($id)
    {
        $this->price = (string) Discipline::find($id)?->price;
    }

    public function generate()
    {
        $this->validate([
            'discipline_id' => 'required|exists:disciplines,id',
            'period'        => 'required|date_format:Y-m',
            'price'         => 'required|numeric|min:0',
        ]);

        // “YYYY-MM” → “YYYY-MM-01”
        $periodDate = Carbon::createFromFormat('Y-m', $this->period)
                             ->startOfMonth()
                             ->toDateString();

        // Verifico si ya existen deudas para esta disciplina y periodo
        $exists = DB::table('athlete_discipline')
            ->where('discipline_id', $this->discipline_id)
            ->where('period', $periodDate)
            ->exists();

            if ($exists) {
                $this->addError('discipline_id', 'Ya existen deudas para esta disciplina y periodo.');
                return;
            }

        // Preparo insert masivo
        $now      = now();
        $athletes = Athlete::whereHas('disciplines', fn($q)=>
                        $q->where('discipline_id', $this->discipline_id))
                    ->pluck('id');

        $rows = $athletes->map(fn($id) => [
            'athlete_id'    => $id,
            'discipline_id' => $this->discipline_id,
            'price'         => $this->price,
            'status'        => 'unpaid',
            'period'        => $periodDate,
            'created_at'    => $now,
            'updated_at'    => $now,
        ])->toArray();

        DB::table('athlete_discipline')->insert($rows);

        $this->dispatch('debtAdded');
        session()->flash('success', 
            "Se generaron deudas de «".
            Discipline::find($this->discipline_id)->name.
            "» para {$athletes->count()} atletas en ".
            Carbon::parse($periodDate)->format('F Y')
        );
    }

    public function render()
    {
        return view('livewire.bulks.bulk-debt');
    }
}
