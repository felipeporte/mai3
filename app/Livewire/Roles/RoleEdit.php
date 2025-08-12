<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleEdit extends Component
{
    public $name;
    public $role;
    public $allPermissions = [];
    public $permission = [];

    public function mount($id)
    {
        $this->role = Role::find($id);
        $this->allPermissions = Permission::get();
        $this->name = $this->role->name;
        $this->permission = $this->role->permissions->pluck('name');
    }
    public function render()
    {
        return view('livewire.roles.role-edit');
    }
    public function submit()
    {
        $this->role->name = $this->name;
        $this->role->syncPermissions($this->permission);
        $this->role->save();

        return to_route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }
}
