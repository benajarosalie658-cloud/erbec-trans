<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offre extends Model
{
    protected $table = 'offres';
    
    protected $fillable = [
        'titre', 'description', 'lieu', 'type_contrat',
        'date_limite', 'competences_requises', 'qualifications',
        'recruteur_id', 'statut'
    ];

    protected $casts = [
        'competences_requises' => 'array',
        'qualifications' => 'array',
        'date_limite' => 'date',
    ];

    public function recruteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recruteur_id');
    }

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }

    public function estActive(): bool
    {
        return $this->statut === 'active' && $this->date_limite >= now();
    }
}