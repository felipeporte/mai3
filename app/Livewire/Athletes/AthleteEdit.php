<?php

namespace App\Livewire\Athletes;

use Livewire\Component;
use App\Models\Athlete;
use App\Models\Tutor;
use App\Models\Discipline;


class AthleteEdit extends Component
{
    public $athlete;
    public $name;
    public $birth_date;
    public $tutor_id;
    public $tutors;

    //propiedad para seleccionar disciplina
    public $disciplines;
    public array $selected = [];
    
    public function mount($id)
    {
        $this->athlete = Athlete::find($id);
        $this->name = $this->athlete->name;
        $this->birth_date = $this->athlete->birth_date;
        $this->tutor_id = $this->athlete->tutor_id;
        $this->tutors = Tutor::all();
        // cargar las disciplinas y precargar sus actuales
        $this->disciplines = Discipline::with('coach')->get();
        $this->selected    = $this->athlete->disciplines->pluck('id')->toArray();
    }

    public function render()
    {
        return view('livewire.athletes.athlete-edit');
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required',
            'birth_date' => 'required|date',
            'tutor_id' => 'nullable|exists:tutor,id', // Assuming tutor_id is a string, adjust as necessary
            'selected' => 'array',
            'selected.*' => 'exists:disciplines,id',
        ]);
        // Actualizar las disciplinas del atleta
        $this->athlete->update([
            'name' => $this->name,
            'birth_date' => $this->birth_date,
            'tutor_id' => $this->tutor_id,
        ]);
        // Sincronizar las disciplinas seleccionadas

        $this->athlete->disciplines()->sync($this->selected);

        return to_route('athletes.index')
            ->with('success', 'Deportista y disciplinas actualizado con éxito.');
    }

}
