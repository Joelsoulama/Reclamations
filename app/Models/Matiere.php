<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Matiere extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'code', 'filiere_id'];

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function enseignants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enseignant_matiere')->where('role', 'enseignant');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class);
    }
}
