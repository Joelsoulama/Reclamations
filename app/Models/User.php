<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'filiere_id',
        'niveau',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class, 'etudiant_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'etudiant_id');
    }

    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'enseignant_matiere');
    }

    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    public function isEnseignant(): bool
    {
        return $this->role === 'enseignant';
    }

    public function isScolarite(): bool
    {
        return $this->role === 'scolarite';
    }

    public function isDirecteurAcademique(): bool
    {
        return $this->role === 'directeur_academique';
    }
}
