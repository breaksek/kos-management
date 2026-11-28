<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_type_id',
        'room_number',
        'price',
        'status',
        'photo',
        'description',
    ];

    /**
     * Relasi Room dengan RoomType.
     * Satu kamar memiliki satu tipe kamar.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Relasi Room dengan Tenant.
     * Satu kamar dapat memiliki beberapa riwayat penghuni.
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * Relasi Room dengan Payment.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Relasi penghuni aktif.
     */
    public function activeTenants(): HasMany
    {
        return $this->hasMany(Tenant::class)
            ->where('status', 'active');
    }
}
