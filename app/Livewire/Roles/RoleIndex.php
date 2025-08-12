<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role; // Assuming you're using Spatie's Permission package

class RoleIndex extends Component
{
    public function render()
    {
        $roles = Role::with('permissions')->get(); 
        return view('livewire.roles.role-index', compact('roles'));
    }
    public function delete($id)
    {
        $role = Role::find($id);
        if ($role) {
            $role->delete();
            return to_route('roles.index')
                ->with('success', 'Rol eliminado con éxito.');
        } else {
            return to_route('roles.index')
                ->with('error', 'Rol no encontrado.');
        }
    }
}
