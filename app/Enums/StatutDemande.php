<?php

namespace App\Enums;

enum StatutDemande: string
{
    case RECEVABLE = 'recevable';
    case NON_RECEVABLE = 'non_recevable';
    case EN_COURS = 'en_cours';
    case VALIDEE = 'validee';
    case REJETEE = 'rejetee';
    case ANNULEE = 'annulee';

    public function label(): string
    {
        return match($this) {
            self::RECEVABLE => 'Recevable',
            self::NON_RECEVABLE => 'Non recevable',
            self::EN_COURS => 'En cours',
            self::VALIDEE => 'Validée',
            self::REJETEE => 'Rejetée',
            self::ANNULEE => 'Annulée',
        };
    }
}