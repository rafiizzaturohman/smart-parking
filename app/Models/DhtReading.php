<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DhtReading extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika mengikuti konvensi Laravel)
    protected $table = 'dht_readings';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'temperature',
        'humidity',
        'created_at',
        'updated_at'
    ];

    // Nonaktifkan timestamps otomatis jika tidak perlu
    public $timestamps = true;

    // Atau gunakan ini jika ingin timestamps custom
    // const CREATED_AT = 'created_at';
    // const UPDATED_AT = 'updated_at';
}