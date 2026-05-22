<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Reserva extends Model {

    protected $fillable = [
        'facility_id', 
        'user_id', 
        'start_time',
    ];

     protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',

    ];

    public function facility(): BelongsTo {
        return $this->belongsTo(Facility::class); 
    }

    public function user(): BelongsTo {
    return $this-> belongsTo(User::class);
    }
}