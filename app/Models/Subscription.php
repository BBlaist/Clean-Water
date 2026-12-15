<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{

    protected $fillable = [
        'frequency',
    ];

    public function donation(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
