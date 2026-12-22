<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketActivity extends Model
{
    // la table n'a pas de colonne updated_at
    const UPDATED_AT = null;

    protected $fillable = ['ticket_id', 'message'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
