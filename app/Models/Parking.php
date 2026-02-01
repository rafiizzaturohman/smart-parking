<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    protected $fillable = [
        'card_id',
        'time_in',
        'time_out',
        'duration',
        'status'
    ];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}

