<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    protected $fillable = [
        'contract_number',
        'party_type',
        'party_id',
        'terms',
        'total_amount',
        'start_date',
        'end_date',
        'status',
        'signature_admin',
        'signature_party',
        'signed_at',
        'created_by',
        'is_sent',
        'sent_at',
        'approval_status',
        'approved_at',
        'reject_reason',
        'otp_code',
        'otp_expires_at'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_at' => 'datetime',
        'total_amount' => 'decimal:2',
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
        'approved_at' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    public function party(): MorphTo
    {
        return $this->morphTo();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($contract) {
            if (empty($contract->contract_number)) {
                $contract->contract_number = 'CNT-' . date('Y') . '-' . str_pad(static::max('id') + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}