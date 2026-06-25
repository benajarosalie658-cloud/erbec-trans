<?php

namespace App\Http\Controllers;

use App\Models\JobOffer;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecruteurController extends Controller
{
    // Affiche la liste des offres du recruteur
    public function index()
    {
        $offres = JobOffer::where('recruiter_id', Auth::id())
            ->withCount('applications')
            ->latest()
            ->paginate(10);
            
        return view('recruteur.offres.index', compact('offres'));
    }

    // Affiche le formulaire de création d'offre
    public function create()
    {
        return view('recruteur.offres.create');
    }

    // Enregistre une nouvelle offre
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'contract_type' => 'required|in:CDI,CDD,Stage,Alternance,Freelance',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'expiry_date' => 'required|date|after:today',
        ]);

        JobOffer::create([
            'recruiter_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'contract_type' => $request->contract_type,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'expiry_date' => $request->expiry_date,
            'is_active' => true,
        ]);

        return redirect()->route('recruteur.offres')->with('success', 'Offre publiée avec succès !');
    }

    // Affiche le formulaire d'édition d'une offre
    public function edit($id)
    {
        $offre = JobOffer::where('recruiter_id', Auth::id())->findOrFail($id);
        return view('recruteur.offres.edit', compact('offre'));
    }

    // Met à jour une offre
    public function update(Request $request, $id)
    {
        $offre = JobOffer::where('recruiter_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'contract_type' => 'required|in:CDI,CDD,Stage,Alternance,Freelance',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'expiry_date' => 'required|date',
        ]);

        $offre->update($request->all());

        return redirect()->route('recruteur.offres')->with('success', 'Offre modifiée avec succès !');
    }

    // Supprime une offre
    public function destroy($id)
    {
        $offre = JobOffer::where('recruiter_id', Auth::id())->findOrFail($id);
        $offre->delete();

        return redirect()->route('recruteur.offres')->with('success', 'Offre supprimée avec succès !');
    }

    // Active/Désactive une offre
    public function toggleStatus($id)
    {
        $offre = JobOffer::where('recruiter_id', Auth::id())->findOrFail($id);
        $offre->is_active = !$offre->is_active;
        $offre->save();

        return redirect()->route('recruteur.offres')->with('success', 'Statut modifié avec succès !');
    }

    // Affiche toutes les candidatures reçues
    public function candidatures(Request $request)
    {
        $query = Application::whereHas('jobOffer', function($q) {
            $q->where('recruiter_id', Auth::id());
        })->with(['candidate', 'jobOffer']);

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $candidatures = $query->latest()->paginate(10);

        // Statistiques
        $statistiques = [
            'total' => Application::whereHas('jobOffer', function($q) {
                $q->where('recruiter_id', Auth::id());
            })->count(),
            'recues' => Application::whereHas('jobOffer', function($q) {
                $q->where('recruiter_id', Auth::id());
            })->where('status', 'reçue')->count(),
            'en_cours' => Application::whereHas('jobOffer', function($q) {
                $q->where('recruiter_id', Auth::id());
            })->where('status', 'en_cours')->count(),
            'entretien' => Application::whereHas('jobOffer', function($q) {
                $q->where('recruiter_id', Auth::id());
            })->where('status', 'entretien')->count(),
            'acceptees' => Application::whereHas('jobOffer', function($q) {
                $q->where('recruiter_id', Auth::id());
            })->where('status', 'acceptée')->count(),
            'refusees' => Application::whereHas('jobOffer', function($q) {
                $q->where('recruiter_id', Auth::id());
            })->where('status', 'refusée')->count(),
        ];

        return view('recruteur.candidatures.index', compact('candidatures', 'statistiques'));
    }

    // Affiche le détail d'une candidature
    public function showCandidature($id)
    {
        $candidature = Application::whereHas('jobOffer', function($q) {
            $q->where('recruiter_id', Auth::id());
        })->with(['candidate', 'jobOffer'])->findOrFail($id);

        return view('recruteur.candidatures.show', compact('candidature'));
    }

    // Met à jour le statut d'une candidature
    public function updateStatus(Request $request, $id)
    {
        $candidature = Application::whereHas('jobOffer', function($q) {
            $q->where('recruiter_id', Auth::id());
        })->findOrFail($id);

        $request->validate([
            'status' => 'required|in:reçue,en_cours,entretien,acceptée,refusée',
            'recruiter_comments' => 'nullable|string',
        ]);

        $candidature->update([
            'status' => $request->status,
            'recruiter_comments' => $request->recruiter_comments,
        ]);

        return redirect()->route('recruteur.candidatures')->with('success', 'Statut mis à jour avec succès !');
    }

    // Planifie un entretien
    public function scheduleInterview(Request $request, $id)
    {
        $candidature = Application::whereHas('jobOffer', function($q) {
            $q->where('recruiter_id', Auth::id());
        })->findOrFail($id);

        $request->validate([
            'interview_date' => 'required|date|after:now',
            'interview_notes' => 'nullable|string',
        ]);

        $candidature->update([
            'interview_date' => $request->interview_date,
            'interview_notes' => $request->interview_notes,
            'status' => 'entretien',
        ]);

        return redirect()->route('recruteur.candidatures')->with('success', 'Entretien programmé avec succès !');
    }
}