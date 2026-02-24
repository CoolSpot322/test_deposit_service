<?php

namespace App\Models\Customer;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'available_balance',
        'locked_balance',
    ];

    protected $casts = [
        'available_balance' => 'string', // для decimal precision
        'locked_balance'    => 'string',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function increaseAvailable(string $amount): void
    {
        $this->available_balance = bcadd($this->available_balance, $amount, 18);
    }

    public function decreaseAvailable(string $amount): void
    {
        $this->available_balance = bcsub($this->available_balance, $amount, 18);
    }

    public function increaseLocked(string $amount): void
    {
        $this->locked_balance = bcadd($this->locked_balance, $amount, 18);
    }

    public function decreaseLocked(string $amount): void
    {
        $this->locked_balance = bcsub($this->locked_balance, $amount, 18);
    }
}