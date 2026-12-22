<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketActivity extends Model
{
    protected $fillable = [
        'ticket_id',
        'message',
    ];
    
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}