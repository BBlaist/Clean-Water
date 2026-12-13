<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'short_description',
        'image_path',
    ];

    public function donation() :HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
