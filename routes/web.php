<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\RecruteurController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Routes Candidat
Route::middleware(['auth'])->prefix('candidat')->name('candidat.')->group(function () {
    Route::get('/offres', [CandidatController::class, 'listeOffres'])->name('offres.liste');
    Route::get('/offres/{offre}', [CandidatController::class, 'detailOffre'])->name('offres.detail');
    Route::get('/candidature/{offre}/soumettre', [CandidatController::class, 'soumettreCandidature'])->name('candidatures.soumettre');
    Route::post('/candidature/{offre}/store', [CandidatController::class, 'storeCandidature'])->name('candidatures.store');
    Route::get('/mes-candidatures', [CandidatController::class, 'mesCandidatures'])->name('mes-candidatures');
});

// Routes Recruteur - Version avec contrôleur
Route::middleware(['auth'])->prefix('recruteur')->name('recruteur.')->group(function () {
    Route::get('/offres', [RecruteurController::class, 'index'])->name('offres');
    Route::get('/offres/publier', [RecruteurController::class, 'create'])->name('publier-offre');
    Route::post('/offres/store', [RecruteurController::class, 'store'])->name('offres.store');
    Route::get('/offres/{offre}/edit', [RecruteurController::class, 'edit'])->name('offres.edit');
    Route::put('/offres/{offre}', [RecruteurController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{offre}', [RecruteurController::class, 'destroy'])->name('offres.destroy');
    Route::post('/offres/{offre}/toggle-status', [RecruteurController::class, 'toggleStatus'])->name('offres.toggle-status');
    Route::get('/candidatures', [RecruteurController::class, 'candidatures'])->name('candidatures');
    Route::get('/candidatures/{candidature}', [RecruteurController::class, 'showCandidature'])->name('candidatures.show');
    Route::patch('/candidatures/{candidature}/status', [RecruteurController::class, 'updateStatus'])->name('candidatures.status');
    Route::post('/candidatures/{candidature}/schedule-interview', [RecruteurController::class, 'scheduleInterview'])->name('candidatures.schedule-interview');
});

// Routes Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/comptes', function () {
        return view('admin.comptes');
    })->name('comptes');
});

// Routes de test
Route::get('/test', \App\Livewire\Test::class);
Route::get('/test-simple', \App\Livewire\TestSimple::class);
Route::get('/test-offres', \App\Livewire\TestOffres::class);
Route::get('/test-offres-direct', function () {
    $offres = \App\Models\JobOffer::all();
    return response()->json($offres);
});
Route::get('/test-simple-offres', function () {
    return view('candidat.offres.simple');
});