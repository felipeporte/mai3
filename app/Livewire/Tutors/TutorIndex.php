<?php

namespace App\Livewire\Tutors;

use Livewire\Component;
use App\Models\Tutor;
class TutorIndex extends Component
{
    public function render()
    {
        $tutors = Tutor::all(); // Fetch all tutors
        return view('livewire.tutors.tutor-index', compact('tutors'));
    }
    public function delete($id)
    {
        $tutor = Tutor::find($id);
        if ($tutor) {
            $tutor->delete();
            return to_route('tutors.index')
                ->with('success', 'Apoderado eliminado con éxito.');
        } else {
            return to_route('tutors.index')
                ->with('error', 'Apoderado no encontrado.');
        }
    }
}
