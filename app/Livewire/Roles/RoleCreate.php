<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleCreate extends Component
{
    public $name;
    public $allPermissions = [];
    public $permission = [];

    public function mount()
    {
        // Initialize any properties or fetch data needed for the component
        $this->allPermissions = Permission::all();
    }
    public function render()
    {
        return view('livewire.roles.role-create');
    }
    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'permission' => 'array',
        ]);

        $role = Role::create(['name' => $this->name]);

        if (!empty($this->permission)) {
            $role->syncPermissions($this->permission);
        }

        return to_route('roles.index')
            ->with('success', 'Rol creado exitosamente.');
    }
}
