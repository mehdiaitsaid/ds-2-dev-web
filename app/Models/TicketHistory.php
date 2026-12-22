<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketHistory extends Model
{
    protected $fillable = [
        'ticket_id',
        'action',
        'details',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
