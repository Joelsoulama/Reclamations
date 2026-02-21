<?php

namespace App\Models;

use App\Enums\StatutDemande;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historique extends Model
{
    use HasFactory;
    protected $fillable = [
        'demande_id',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'ancien_statut' => StatutDemande::class,
            'nouveau_statut' => StatutDemande::class,
        ];
    }

    public function demande(): BelongsTo
    {
        return $this->belongsTo(Demande::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
