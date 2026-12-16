<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = [
        'role' => 'donor',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function receiptDetails(): HasOne
    {
        return $this->hasOne(UserReceiptDetail::class, 'user_id');
    }

    public function canManageProjects(): bool
    {
        return in_array($this->role, ['support', 'admin'], true);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** @return Builder<Subscription> */
    public function activeMonthlySubscriptions(): Builder
    {
        return Subscription::query()
            ->where('frequency', '28')
            ->whereNull('cancelled_at')
            ->whereIn('id', $this->donations()->whereNotNull('paid_at')->select('subscription_id'))
            ->whereDoesntHave('donation', fn (Builder $query) => $query->where('user_id', '!=', $this->id));
    }

    /**
     * Called with the user locked inside a transaction. Detach paid donations
     * before the database cascades deletion to the remaining account records.
     */
    public function deleteAccount(): void
    {
        $this->activeMonthlySubscriptions()->update(['cancelled_at' => now()]);
        $this->donations()->whereNotNull('paid_at')->update([
            'user_id' => null,
            'name' => null,
            'email' => null,
            'bank_name' => null,
        ]);

        DB::table('sessions')->where('user_id', $this->id)->delete();
        DB::table('password_reset_tokens')->where('email', $this->email)->delete();
        $this->delete();
    }
}
