<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    public function project() :BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function subscription() :BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
