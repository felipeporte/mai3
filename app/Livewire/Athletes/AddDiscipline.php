<?php

namespace App\Livewire\Athletes;

use Livewire\Component;
use App\Models\Athlete;
use App\Models\Discipline;
use Illuminate\Support\Carbon;

class AddDiscipline extends Component
{
    public Athlete $athlete;
    public $disciplines;
    public $discipline_id = null;
    public $price = '';
    public $period = null;

    public function mount(Athlete $athlete)
    {
        $this->athlete     = $athlete;
        $this->disciplines = Discipline::with('coach')->get();
        $this->period      = now()->format('Y-m'); // Asignación inicial de periodo
    }

    // ④ Livewire invoca esto AUTOMÁTICAMENTE
    public function updatedDisciplineId($value)
    {
        // ---- PRIMERA FASE: PRUEBA EL HOOK ----
        // Descomenta estas líneas para ver si entra al hook:
        //dd('✅ updatedDisciplineId fired!', $value, optional(Discipline::find($value))->price);

        // ---- SEGUNDA FASE: ASIGNACIÓN REAL ----
        if ($value) {
            $disc           = Discipline::find($value);
            $this->price    = $disc?->price ?? '';
        } else {
            $this->price    = '';
        }
    }

    public function add()
    {
        $this->validate([
            'discipline_id' => 'required|exists:disciplines,id',
            'price'         => 'required|numeric|min:0',
            'period'        => 'required|date_format:Y-m',
        ]);

        $periodDate = Carbon::createFromFormat('Y-m', $this->period)
            ->startOfMonth()
            ->toDateString();

        $this->athlete
            ->disciplines()
            ->attach($this->discipline_id, [
                'price'  => $this->price,
                'status' => 'unpaid',
                'period' => $periodDate,
            ]);

        $this->reset(['discipline_id', 'price']);
        $this->dispatch('debtAdded');
    }

    public function render()
    {
        return view('livewire.athletes.add-discipline');
    }
}
