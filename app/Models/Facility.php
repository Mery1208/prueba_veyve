<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Facility extends Model {

    protected $fillable = [
        'name', 
        'description', 
        'owner_id',
    ];

    public function owner(): BelongsTo{
       return $this->belongsTo(User::class, 'owner_id');
    }

    public function reservas(): HasMany{
        return $this->hasMany(Reserva::class);
    }

}