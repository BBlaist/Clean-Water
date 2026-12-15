<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

#[Fillable([
    'full_legal_name',
    'street_address',
    'postal_code',
    'city',
    'country_code',
])]
class UserReceiptDetail extends Model
{
    protected $primaryKey = 'user_id';

    public $incrementing = false;

    public const CREATED_AT = null;

    public const RULES = [
        'full_legal_name' => ['required', 'string', 'max:255'],
        'street_address' => ['required', 'string', 'max:255'],
        'postal_code' => ['required', 'string', 'max:255'],
        'city' => ['required', 'string', 'max:255'],
        'country_code' => ['required', 'string', 'size:2', 'alpha:ascii'],
    ];

    public function isComplete(): bool
    {
        return Validator::make($this->getAttributes(), self::RULES)->passes();
    }

    /** @return array{donor_full_name: string, donor_address: string} */
    public function donorSnapshot(): array
    {
        return [
            'donor_full_name' => $this->full_legal_name,
            'donor_address' => implode("\n", [
                $this->street_address,
                $this->postal_code.' '.$this->city,
                $this->country_code,
            ]),
        ];
    }
}
