<?php

namespace App\Livewire\Tutors;

use Livewire\Component;
use App\Models\Tutor;

class TutorShow extends Component
{
    public $tutor;

    public function mount($id)
    {
        $this->tutor = Tutor::find($id);
    }
    public function render()
    {
        $tutors = Tutor::with('athletes')->get();
        return view('livewire.tutors.tutor-show', compact('tutors'));
    }
}
