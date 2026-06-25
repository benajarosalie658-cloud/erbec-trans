<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidature extends Model
{
    protected $fillable = [
        'offre_id', 'candidat_id', 'nom_complet', 'email', 'telephone',
        'lettre_motivation', 'cv_path', 'experiences', 'formations',
        'statut', 'date_entretien', 'commentaire_recruteur'
    ];

    protected $casts = [
        'experiences' => 'array',
        'formations' => 'array',
        'date_entretien' => 'datetime',
    ];

    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class);
    }

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'candidat_id');
    }

    public function getStatutBadgeAttribute(): string
    {
        $badges = [
            'reçue' => 'badge-info',
            'en_cours' => 'badge-warning',
            'entretien' => 'badge-primary',
            'acceptée' => 'badge-success',
            'refusée' => 'badge-danger',
        ];
        
        return $badges[$this->statut] ?? 'badge-secondary';
    }
}