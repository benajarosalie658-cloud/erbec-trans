<?php

namespace App\Livewire\Candidatures;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Application;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SoumettreCandidature extends Component
{
    use WithFileUploads;

    public $offre;
    public $lettre_motivation;
    public $cv;

    public function mount($offre)
    {
        $this->offre = JobOffer::findOrFail($offre);
    }

    public function soumettre()
    {
        $this->validate([
            'lettre_motivation' => 'required|string|min:50',
            'cv' => 'required|file|mimes:pdf|max:5120',
        ]);

        $cvPath = $this->cv->store('cvs', 'public');

        Application::create([
            'candidate_id' => Auth::id(),
            'job_offer_id' => $this->offre->id,
            'cover_letter' => $this->lettre_motivation,
            'resume_path' => $cvPath,
            'status' => 'reçue',
        ]);

        session()->flash('success', '✅ Votre candidature a été envoyée avec succès !');

        return redirect()->route('candidat.offres.liste');
    }

    public function render()
    {
        return view('livewire.candidatures.soumettre-candidature');
    }
}