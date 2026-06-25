<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Application;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirection selon le rôle
        if ($user->role_id == 1) {
            return redirect()->route('admin.comptes');
        } elseif ($user->role_id == 2) {
            return redirect()->route('recruteur.offres');
        } elseif ($user->role_id == 3) {
            return redirect()->route('candidat.offres.liste');
        }
        
        return redirect('/');
    }
}
