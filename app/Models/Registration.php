<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = ['participant_id', 'event_id', 'coupon_code', 'status'];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function prizeWinners()
    {
        return $this->hasMany(PrizeWinner::class);
    }
}
