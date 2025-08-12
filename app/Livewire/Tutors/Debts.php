<?php

namespace App\Livewire\Tutors;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Tutor;
use Carbon\Carbon;

class Debts extends Component
{
    public Tutor $tutor;
    /** Periodo a mostrar, formato "YYYY-MM" */
    public string $viewPeriod;
    public array $deudasPorCoach = [];

    public function mount(Tutor $tutor)
    {
        // Eager‐load athletes → disciplines → coach
        $this->tutor = $tutor->load('athletes.disciplines.coach');

        // Asignación inicial del periodo a mostrar
        $this->viewPeriod = now()->format('Y-m');
        $this->calculateDebts();
    }

    private function calculateDebts(): void
    {
        // converimos viewPeriod(YYYY-MM) a Carbon "Y-m-01"
        $filterMonth = Carbon::createFromFormat('Y-m', $this->viewPeriod)
                                ->startOfMonth();

        // 1) Aplana todas las disciplinas de los atletas
        $allDisciplines = $this->tutor
            ->athletes                // Collection<Athlete>
            ->flatMap->disciplines;   // Collection<Discipline> con pivot


        // 2) Filtra sólo las pendientes
        $pending = $allDisciplines
            ->filter(fn($d) => $d->pivot->status === 'unpaid' 
                                && $d->pivot->period?->eq($filterMonth));

        // 3) Agrupa por coach y suma los precios del pivot
        $this->deudasPorCoach = $pending
            ->groupBy(fn($d) => $d->coach->name)
            ->map(fn($group) => (float) $group->sum(fn($d) => $d->pivot->price))
            ->toArray();
    }

    #[On('debtAdded')]
    public function refreshDebts(): void
    {
        // recarga relaciones y vuelve a calcular
        $this->tutor->load('athletes.disciplines.coach');
        $this->calculateDebts();
    }
    public function updatedViewPeriod(string $value): void
    {
        // Cuando cambia el periodo, recalcula las deudas
        $this->viewPeriod = $value;
        $this->calculateDebts();
    }

    public function render()
    {
        return view('livewire.tutors.debts', [
            // aquí incluimos el tutor para que la vista lo vea
            'tutor'          => $this->tutor,
            'deudasPorCoach' => $this->deudasPorCoach,
        ]);
    }
}
