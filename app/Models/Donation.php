<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'user_id',
        'project_id',
        'amount_cents',
        'name',
        'email',
        'subscription_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project() :BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function subscription() :BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
