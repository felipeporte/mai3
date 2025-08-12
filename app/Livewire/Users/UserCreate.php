<?php

namespace App\Livewire\Users;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UserCreate extends Component
{
    public $name;
    public $email;
    public $password; 
    public $password_confirmation;
    public $allRoles;
    public $roles = [];

    public function mount()
    {
        $this->allRoles = Role::all();
    }
    public function render()
    {
        return view('livewire.users.user-create');
    }
    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|same:password_confirmation',
            'roles' => 'required',
        ]);


        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);
        $user->syncRoles($this->roles);
        return to_route('users.index')
            ->with('success', 'User created successfully.');


    }
}
