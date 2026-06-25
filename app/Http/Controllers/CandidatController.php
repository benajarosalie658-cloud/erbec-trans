<?php

namespace App\Http\Controllers;

use App\Models\JobOffer;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CandidatController extends Controller
{
    public function listeOffres()
    {
        $offres = JobOffer::where('is_active', true)
            ->where('expiry_date', '>=', now())
            ->latest()
            ->paginate(10);
            
        return view('candidat.offres.liste', compact('offres'));
    }

    public function detailOffre($id)
    {
        $offre = JobOffer::findOrFail($id);
        return view('candidat.offres.detail', compact('offre'));
    }

    public function soumettreCandidature($offreId)
    {
        $offre = JobOffer::findOrFail($offreId);
        return view('candidat.candidatures.soumettre', compact('offre'));
    }

    public function storeCandidature(Request $request, $offreId)
    {
        // Validation des champs
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'required|string|max:20',
            'ville' => 'required|string|max:100',
            'lettre_motivation' => 'required|string|min:50',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Upload du CV
        $cvPath = $request->file('cv')->store('cvs', 'public');

        // Création de la candidature
        $application = Application::create([
            'candidate_id' => Auth::id(),
            'job_offer_id' => $offreId,
            'cover_letter' => $request->lettre_motivation,
            'resume_path' => $cvPath,
            'status' => 'reçue',
        ]);

        // Redirection avec message de succès vers la page des candidatures
        return redirect()
            ->route('candidat.mes-candidatures')
            ->with('success', '✅ Votre candidature a été envoyée avec succès !');
    }

    // Nouvelle méthode pour afficher les candidatures du candidat
    public function mesCandidatures()
    {
        $candidatures = Application::where('candidate_id', Auth::id())
            ->with('jobOffer')
            ->latest()
            ->paginate(10);
        
        return view('candidat.mes-candidatures', compact('candidatures'));
    }
}