<?php

namespace App\Livewire\Recruteur;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Offre;
use Illuminate\Support\Facades\Auth;

class MesOffres extends Component
{
    use WithPagination;
    
    public $search = '';
    public $statut = '';
    
    public function render()
    {
        $offres = Offre::where('recruteur_id', Auth::id())
            ->when($this->search, function($query) {
                $query->where('titre', 'like', '%' . $this->search . '%');
            })
            ->when($this->statut, function($query) {
                $query->where('statut', $this->statut);
            })
            ->latest()
            ->paginate(10);
            
        return view('livewire.recruteur.mes-offres', ['offres' => $offres]);
    }
    
    public function deleteOffre($id)
    {
        $offre = Offre::find($id);
        if ($offre && $offre->recruteur_id == Auth::id()) {
            $offre->delete();
            session()->flash('message', 'Offre supprimée avec succès');
        }
    }
}