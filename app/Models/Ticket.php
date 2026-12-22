<?php

namespace App\Models;
use app\Models\Ticket_Activity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        
    ];

    public function activities()
    {
        return $this->hasMany(TicketActivity::class);
    }

}
