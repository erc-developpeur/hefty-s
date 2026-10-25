<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'en_attente';
    case Preparing = 'en_preparation';
    case Ready = 'prete';
    case Completed = 'terminee';
    case Cancelled = 'annulee';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::Preparing => 'En préparation',
            self::Ready => 'Prête',
            self::Completed => 'Terminée',
            self::Cancelled => 'Annulée',
        };
    }

    // Classe CSS utilisée pour la couleur du badge
    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'badge--yellow',
            self::Preparing => 'badge--blue',
            self::Ready => 'badge--green',
            self::Completed => 'badge--grey',
            self::Cancelled => 'badge--red',
        };
    }
}
