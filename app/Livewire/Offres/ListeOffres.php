<?php

namespace App\Livewire\Offres;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Offre;

class ListeOffres extends Component
{
    use WithPagination;
    
    public $search = '';
    public $typeContrat = '';
    public $lieu = '';
    
    public function render()
    {
        $offres = Offre::where('statut', 'active')
            ->where('date_limite', '>=', now())
            ->when($this->search, function($query) {
                $query->where('titre', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->typeContrat, function($query) {
                $query->where('type_contrat', $this->typeContrat);
            })
            ->when($this->lieu, function($query) {
                $query->where('lieu', 'like', '%' . $this->lieu . '%');
            })
            ->latest()
            ->paginate(9);
            
        return view('livewire.offres.liste-offres', ['offres' => $offres]);
    }
    
    public function resetFilters()
    {
        $this->search = '';
        $this->typeContrat = '';
        $this->lieu = '';
    }
}