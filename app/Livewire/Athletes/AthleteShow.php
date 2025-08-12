<?php

namespace App\Livewire\Athletes;

use Livewire\Component;
use App\Models\Athlete;

class AthleteShow extends Component
{
    public $athlete;


    public function mount($id)
    {
        $this->athlete = Athlete::find($id);

    }
    public function render()
    {
         $athletes = Athlete::with('tutor')->get();
        return view('livewire.athletes.athlete-show', compact('athletes'));
    }
}
