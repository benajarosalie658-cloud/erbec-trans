<?php

namespace App\Livewire\Recruteur;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Candidature;
use App\Models\Offre;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class GererCandidatures extends Component
{
    use WithPagination;
    
    public $offre_id = null;
    public $statut = '';
    
    public function render()
    {
        $query = Candidature::whereHas('offre', function($q) {
            $q->where('recruteur_id', Auth::id());
        });
        
        if ($this->offre_id) {
            $query->where('offre_id', $this->offre_id);
        }
        
        if ($this->statut) {
            $query->where('statut', $this->statut);
        }
        
        $candidatures = $query->with(['offre', 'candidat'])->latest()->paginate(10);
        
        $offres = Offre::where('recruteur_id', Auth::id())->get();
        
        return view('livewire.recruteur.gerer-candidatures', [
            'candidatures' => $candidatures,
            'offres' => $offres
        ]);
    }
    
    public function updateStatut($candidatureId, $newStatut)
    {
        $candidature = Candidature::find($candidatureId);
        if ($candidature && $candidature->offre->recruteur_id == Auth::id()) {
            $candidature->update(['statut' => $newStatut]);
            
            // Notifier le candidat
            Notification::create([
                'user_id' => $candidature->candidat_id,
                'titre' => 'Mise à jour de votre candidature',
                'message' => "Votre candidature pour l'offre {$candidature->offre->titre} est maintenant : " . $newStatut,
                'type' => 'statut_change',
                'data' => ['candidature_id' => $candidature->id]
            ]);
            
            session()->flash('message', 'Statut mis à jour avec succès');
        }
    }
    
    public function scheduleInterview($candidatureId, $date, $lieu, $type)
    {
        $candidature = Candidature::find($candidatureId);
        if ($candidature && $candidature->offre->recruteur_id == Auth::id()) {
            $candidature->update([
                'date_entretien' => $date,
                'statut' => 'entretien'
            ]);
            
            // Créer l'entretien
            \App\Models\Entretien::create([
                'candidature_id' => $candidature->id,
                'date_entretien' => $date,
                'lieu' => $lieu,
                'type' => $type,
                'statut' => 'planifie'
            ]);
            
            // Notifier le candidat
            Notification::create([
                'user_id' => $candidature->candidat_id,
                'titre' => 'Entretien programmé',
                'message' => "Un entretien a été programmé pour le {$date}",
                'type' => 'entretien_planifie',
                'data' => ['candidature_id' => $candidature->id]
            ]);
            
            session()->flash('message', 'Entretien programmé avec succès');
        }
    }
}