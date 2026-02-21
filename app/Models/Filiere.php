<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'code'];

    public function etudiants(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'etudiant');
    }

    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class);
    }
}
