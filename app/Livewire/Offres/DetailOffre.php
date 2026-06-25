<?php

namespace App\Livewire\Offres;

use Livewire\Component;
use App\Models\Offre;

class DetailOffre extends Component
{
    public Offre $offre;
    
    public function mount(Offre $offre)
    {
        $this->offre = $offre;
    }
    
    public function render()
    {
        return view('livewire.offres.detail-offre');
    }
}