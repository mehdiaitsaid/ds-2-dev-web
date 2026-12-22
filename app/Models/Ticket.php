<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'priority', 'status'])]
class Ticket extends Model
{
    // Valeurs autorisées (clé stockée en base => libellé affiché)
    public const PRIORITIES = [
        'low' => 'Basse',
        'normal' => 'Normale',
        'high' => 'Haute',
    ];

    public const STATUSES = [
        'new' => 'Nouveau',
        'in_progress' => 'En cours',
        'resolved' => 'Résolu',
    ];

    // Statut par défaut d'une nouvelle demande
    protected $attributes = [
        'status' => 'new',
    ];

    // Une demande possède plusieurs activités (historique)
    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class);
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
