<?php

namespace App\Livewire\Athletes;

use Livewire\Component;
use App\Models\Athlete;
use App\Models\Tutor;

class AthleteCreate extends Component
{
    public $name;
    public $birth_date;
    public $tutor_id;
    public $tutors;

    public function mount()
    {
        $this->name       = '';
        $this->birth_date = '';
        $this->tutor_id   = null;
        $this->tutors     = Tutor::all();
    }

    public function render()
    {
        
        return view('livewire.athletes.athlete-create');
    }
      public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'tutor_id' => 'nullable|exists:tutor,id',
        ]);


        Athlete::create([
            'name' => $this->name,
            'birth_date' => $this->birth_date,
            'tutor_id' => $this->tutor_id,
        ]);
        return to_route('athletes.index')
            ->with('success', 'Deportista creado exitosamente.');


    }
}
