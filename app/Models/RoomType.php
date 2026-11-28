<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'facilities',
        'base_price',
    ];

    /**
     * Relasi RoomType dengan Rooms.
     * Satu tipe kamar memiliki banyak kamar.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
