<?php

namespace App\Livewire\Tutors;

use Livewire\Component;
use App\Models\Tutor;

class TutorCreate extends Component
{
    public $name;
    
    public function render()
    {
        return view('livewire.tutors.tutor-create');
    }
    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        // Assuming you have a Tutor model to handle the creation
        Tutor::create([
            'name' => $this->name,
        ]);

        return to_route('tutors.index')
            ->with('success', 'Tutor creado exitosamente.');
    }
}
