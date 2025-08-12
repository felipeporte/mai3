<?php

namespace App\Livewire\Athletes;

use Livewire\Component;
use App\Models\Athlete;

class AthleteIndex extends Component
{


    public function delete($id)
    {
        $athlete = Athlete::find($id);
        if ($athlete) {
            $athlete->delete();
            return to_route('athletes.index')
                ->with('success', 'Deportista eliminado con éxito.');
        } else {
            return to_route('athletes.index')
                ->with('error', 'Deportista no encontrado.');
        }
    }
        public function render()
    {
        $athletes = Athlete::with('tutor')->get(); 
        return view('livewire.athletes.athlete-index', compact('athletes'));
    }
}
