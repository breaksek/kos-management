<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'tenant_id',
        'room_id',
        'billing_month',
        'billing_year',
        'amount',
        'payment_proof',
        'status',
        'notes',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'billing_month' => 'integer',
            'billing_year' => 'integer',
            'amount' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Relasi Payment dengan Tenant.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Relasi Payment dengan Room.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
