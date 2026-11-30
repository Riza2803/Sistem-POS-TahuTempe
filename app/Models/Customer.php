<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'market_name',
        'phone',
        'address',
        'credit_limit',
        'current_debt',
        'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'current_debt' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function debtPayments()
    {
        return $this->hasMany(DebtPayment::class);
    }

    public function getDebtStatusAttribute(): string
    {
        if ($this->current_debt <= 0) {
            return 'lunas';
        }
        
        $latestUnpaid = $this->transactions()
            ->where('payment_status', '!=', 'paid')
            ->whereNotNull('due_date')
            ->orderBy('due_date', 'asc')
            ->first();

        if (!$latestUnpaid || !$latestUnpaid->due_date) {
            return 'belum_jatuh';
        }

        $today = now()->startOfDay();
        $due = \Carbon\Carbon::parse($latestUnpaid->due_date)->startOfDay();

        if ($due->lessThanOrEqualTo($today)) {
            return 'jatuh_tempo';
        } elseif ($due->diffInDays($today) == 1) {
            return 'besok_tempo';
        }

        return 'belum_jatuh';
    }
}
