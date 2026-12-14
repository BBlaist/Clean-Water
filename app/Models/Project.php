<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'short_description',
        'description',
        'image_path',
        'location',
    ];


    public function donations()
    {
        return $this->hasMany(Donation::class, 'projects_id');
    }
}
