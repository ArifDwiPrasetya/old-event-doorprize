<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = ['fullname', 'nik', 'address', 'phone_number'];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
