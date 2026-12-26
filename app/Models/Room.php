<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_type_id',
        'room_number',
        'floor',
        'size',
        'price',
        'status',
        'photo',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'price' => 'integer',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class)->orderByDesc('check_in_date');
    }

    public function activeTenant(): HasOne
    {
        return $this->hasOne(Tenant::class)
            ->where('status', 'aktif')
            ->latestOfMany('check_in_date');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function syncOccupancyStatus(): void
    {
        if ($this->status === 'perbaikan') {
            return;
        }

        $hasActiveTenant = $this->tenants()
            ->where('status', 'aktif')
            ->exists();

        $this->update([
            'status' => $hasActiveTenant ? 'terisi' : 'tersedia'
        ]);
    }
}
