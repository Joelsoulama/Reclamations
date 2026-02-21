<?php

namespace App\Models;

use App\Enums\StatutDemande;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Demande extends Model
{
    use HasFactory;
    protected $fillable = [
        'objet',
        'motif',
        'justification',
        'etudiant_id',
        'matiere_id',
        'note_concernee',
        'statut',
        'enseignant_id',
    ];

    protected function casts(): array
    {
        return [
            'statut' => StatutDemande::class,
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(Historique::class);
    }
}
