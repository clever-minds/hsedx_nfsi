<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'user_id',
        'subject',
        'description',
        'priority',
        'status',
        'assigned_to'
    ];

    /**
     * Auto generate 5 digit time based ticket number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            do {
                // Time + random mix (safe)
                $ticketNumber = substr(time() . rand(10, 99), -5);
            } while (self::where('ticket_number', $ticketNumber)->exists());

            $ticket->ticket_number = $ticketNumber;
        });
    }

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
{
    return $this->hasMany(TicketReply::class)
                ->orderBy('id', 'asc');   // 🔥 ASC guaranteed
}
    }

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
