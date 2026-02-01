<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['uid', 'owner_name', 'balance'];

    public function parkings()
    {
        return $this->hasMany(Parking::class);
    }
}
