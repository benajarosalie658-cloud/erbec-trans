<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Role;

class GererComptes extends Component
{
    use WithPagination;
    
    public $search = '';
    public $role_filter = '';
    
    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->role_filter) {
            $query->where('role_id', function($q) {
                $q->select('id')->from('roles')->where('name', $this->role_filter);
            });
        }

        $users = $query->latest()->paginate(10);
        $roles = Role::all();
        
        return view('livewire.admin.gerer-comptes', [
            'users' => $users,
            'roles' => $roles
        ]);
    }
    
    public function changeRole($userId, $roleName)
    {
        $user = User::find($userId);
        if ($user) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $user->role_id = $role->id;
                $user->save();
                session()->flash('success', 'Rôle modifié avec succès');
            }
        }
    }
    
    public function deleteUser($userId)
    {
        $user = User::find($userId);
        if ($user && $user->id != auth()->id()) {
            $user->delete();
            session()->flash('success', 'Utilisateur supprimé avec succès');
        }
    }
    
    public function resetFilters()
    {
        $this->search = '';
        $this->role_filter = '';
    }
}
