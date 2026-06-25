<?php

namespace App\Livewire\Recruteur;

use Livewire\Component;
use App\Models\Offre;
use Illuminate\Support\Facades\Auth;

class PublierOffre extends Component
{
    public $titre;
    public $description;
    public $lieu;
    public $type_contrat;
    public $date_limite;
    public $competences_requises = [];
    public $qualifications = [];
    
    public $newCompetence = '';
    public $newQualification = '';
    
    protected $rules = [
        'titre' => 'required|min:5|max:255',
        'description' => 'required|min:50',
        'lieu' => 'required',
        'type_contrat' => 'required',
        'date_limite' => 'required|date|after:today',
    ];
    
    public function addCompetence()
    {
        if (!empty($this->newCompetence)) {
            $this->competences_requises[] = $this->newCompetence;
            $this->newCompetence = '';
        }
    }
    
    public function removeCompetence($index)
    {
        unset($this->competences_requises[$index]);
        $this->competences_requises = array_values($this->competences_requises);
    }
    
    public function addQualification()
    {
        if (!empty($this->newQualification)) {
            $this->qualifications[] = $this->newQualification;
            $this->newQualification = '';
        }
    }
    
    public function removeQualification($index)
    {
        unset($this->qualifications[$index]);
        $this->qualifications = array_values($this->qualifications);
    }
    
    public function save()
    {
        $this->validate();
        
        Offre::create([
            'titre' => $this->titre,
            'description' => $this->description,
            'lieu' => $this->lieu,
            'type_contrat' => $this->type_contrat,
            'date_limite' => $this->date_limite,
            'competences_requises' => $this->competences_requises,
            'qualifications' => $this->qualifications,
            'recruteur_id' => Auth::id(),
            'statut' => 'active'
        ]);
        
        session()->flash('message', 'Offre publiée avec succès!');
        return redirect()->route('recruteur.offres');
    }
    
    public function render()
    {
        return view('livewire.recruteur.publier-offre');
    }
}