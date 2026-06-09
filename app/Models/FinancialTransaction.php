<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

class FinancialTransaction extends Model
{
    protected $fillable = [
        'transactionable_id',
        'transactionable_type',
        'user_id',
        'amount',
        'type',
        'status',
        'description',
        'reference_number',
        'due_date',
        'paid_at',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
