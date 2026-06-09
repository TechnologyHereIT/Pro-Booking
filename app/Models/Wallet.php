<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'pending_balance',
        'currency',
        'is_active'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function credit(float $amount, string $description, $referenceType = null, $referenceId = null, $createdBy = null)
    {
        return \DB::transaction(function() use ($amount, $description, $referenceType, $referenceId, $createdBy) {
            $balanceBefore = $this->balance;
            $balanceAfter = $this->balance + $amount;

            $this->update([
                'balance' => $balanceAfter
            ]);

            return $this->transactions()->create([
                'user_id' => $this->user_id,
                'amount' => $amount,
                'type' => 'credit',
                'description' => $description,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'completed',
                'created_by' => $createdBy
            ]);
        });
    }

    public function debit(float $amount, string $description, $referenceType = null, $referenceId = null, $createdBy = null)
    {
        if($this->balance < $amount) {
            throw new \Exception("رصيد المحفظة غير كافي");
        }

        return \DB::transaction(function() use ($amount, $description, $referenceType, $referenceId, $createdBy) {
            $balanceBefore = $this->balance;
            $balanceAfter = $this->balance - $amount;

            $this->update([
                'balance' => $balanceAfter
            ]);

            return $this->transactions()->create([
                'user_id' => $this->user_id,
                'amount' => $amount,
                'type' => 'debit',
                'description' => $description,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'completed',
                'created_by' => $createdBy
            ]);
        });
    }

    public static function getForUser($userId)
    {
        return self::firstOrCreate(
            ['user_id' => $userId],
            ['balance' => 0, 'pending_balance' => 0]
        );
    }
}