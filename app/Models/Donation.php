
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    public const BOTTLES_PER_EURO = 53;
    public const GRAMS_PER_BOTTLE = 25;     // PLACEHOLDER: vul jullie eigen aanname in
    public const LITERS_PER_BOTTLE = 10;    // PLACEHOLDER: vul jullie eigen aanname in

    protected $fillable = [
        'user_id',
        'project_id',
        'amount_cents',
        'name',
        'email',
        'subscription_id',
    ];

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

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'projects_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    // Donation::paidInYear(2026) or $user->donations()->paidInYear(2026)
    public function scopePaidInYear($query, int $year)
    {
        return $query->whereNotNull('paid_at')
            ->whereYear('paid_at', $year);
    }

    // Calculates using cents (integers) to avoid rounding errors
    public static function bottlesFor(int $cents): int
    {
        return intdiv($cents * self::BOTTLES_PER_EURO, 100);
    }
}
