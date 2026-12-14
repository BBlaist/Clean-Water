<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    public const BOTTLES_PER_EURO = 53;
    public const GRAMS_PER_BOTTLE = 25;     // PLACEHOLDER: vul jullie eigen aanname in
    public const LITERS_PER_BOTTLE = 10;    // PLACEHOLDER: vul jullie eigen aanname in

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // jouw kolom heet projects_id, dus die moet je expliciet meegeven
    public function project()
    {
        return $this->belongsTo(Project::class, 'projects_id');
    }

    // Donation::paidInYear(2026) of $user->donations()->paidInYear(2026)
    public function scopePaidInYear($query, int $year)
    {
        return $query->whereNotNull('paid_at')->whereYear('paid_at', $year);
    }

    // rekent met centen (integers), dus geen afrondingsfouten
    public static function bottlesFor(int $cents): int
    {
        return intdiv($cents * self::BOTTLES_PER_EURO, 100);
    }
}
