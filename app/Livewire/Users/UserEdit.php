<?php

namespace App\Livewire\Users;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserEdit extends Component
{
    public $name;
    public $user; // User model instance
    public $email;
    public $password;
    public $password_confirmation;
    public $allRoles;
    public $roles = [];

    public function mount($id)
    {
            $this->user = User::find($id);
            $this->name = $this->user->name;
            $this->email = $this->user->email;
            $this->allRoles = Role::all();
            $this->roles = $this->user->roles()->pluck('name'); // Get current roles

    }
    
    public function render()
    {
        return view('livewire.users.user-edit');
    }
       public function submit()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'same:password_confirmation',
        ]);
        $this->user->name = $this->name;
        $this->user->email = $this->email;
        if ($this->password) {
            $this->user->password = Hash::make($this->password);
        }
        $this->user->save();
        $this->user->syncRoles($this->roles); // Sync roles

        
        return to_route('users.index')
            ->with('success', 'User Actualizado.');


    }
}
