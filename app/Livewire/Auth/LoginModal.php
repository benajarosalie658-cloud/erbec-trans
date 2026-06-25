<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LoginModal extends Component
{
    public $showModal = false;
    public $email = '';
    public $password = '';
    public $remember = false;
    public $role = 'candidat';
    
    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];
    
    protected $messages = [
        'email.required' => 'L\'email est requis',
        'email.email' => 'Email invalide',
        'password.required' => 'Le mot de passe est requis',
        'password.min' => 'Le mot de passe doit contenir au moins 6 caractères',
    ];
    
    public function toggleModal()
    {
        $this->showModal = !$this->showModal;
        $this->reset(['email', 'password', 'remember']);
        $this->resetErrorBag();
    }
    
    public function login()
    {
        $this->validate();
        
        $credentials = [
            'email' => $this->email,
            'password' => $this->password
        ];
        
        if (Auth::attempt($credentials, $this->remember)) {
            $user = Auth::user();
            
            // Vérifier le rôle sélectionné
            $hasRole = match($this->role) {
                'admin' => $user->hasRole('admin'),
                'recruteur' => $user->hasRole('recruteur'),
                'candidat' => $user->hasRole('candidat'),
                default => true,
            };
            
            if ($hasRole) {
                $this->showModal = false;
                session()->flash('message', 'Bienvenue ' . $user->name . ' !');
                return redirect()->intended('/dashboard');
            } else {
                Auth::logout();
                $this->addError('email', 'Vous n\'avez pas le rôle ' . $this->role . ' requis.');
            }
        } else {
            $this->addError('email', 'Email ou mot de passe incorrect.');
        }
    }
    
    public function render()
    {
        return view('livewire.auth.login-modal');
    }
}