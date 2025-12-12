<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Ocena extends Model
{
    protected $table = 'ocene';

    protected $fillable = [
        'user_id',
        'predmet',
        'ocena',
        'profesor',
    ];

    // Jedna ocena pripada jednom korisniku
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
