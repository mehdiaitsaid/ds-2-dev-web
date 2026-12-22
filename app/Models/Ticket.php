<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
    ];

    public function histories()
    {
        return $this->hasMany(TicketHistory::class);
    }
}
