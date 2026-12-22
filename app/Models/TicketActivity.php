<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketActivity extends Model
{
    public $timestamps = false;

    protected $fillable = ['ticket_id', 'message', 'created_at'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
