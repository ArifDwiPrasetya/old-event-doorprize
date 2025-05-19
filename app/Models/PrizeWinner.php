<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrizeWinner extends Model
{
    protected $fillable = ['registration_id', 'prize_id'];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function prize()
    {
        return $this->belongsTo(Prize::class);
    }
}
