<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['message'])]
class TicketActivity extends Model
{
    // Relation inverse : une activité appartient à une demande
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
