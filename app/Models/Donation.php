<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    public const MAX_AMOUNT_EUROS = 500;

    protected $fillable = [
        'user_id',
        'project_id',        // was projects_id
        'subscription_id',
        'amount_cents',
        'paid_at',
        'payment_method',
        'bank_name',
        'payment_reference',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);   // geen 'projects_id' meer
    }

    public const BOTTLES_PER_EURO = 53;

    public const GRAMS_PER_BOTTLE = 25;     // PLACEHOLDER: vul jullie eigen aanname in

    public const LITERS_PER_BOTTLE = 10;    // PLACEHOLDER: vul jullie eigen aanname in

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // jouw kolom heet projects_id, dus die moet je expliciet meegeven

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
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
