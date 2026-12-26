<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Room extends Model
{
    protected $fillable = ['room_number', 'name', 'type', 'price', 'capacity', 'facilities', 'description', 'status'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'capacity' => 'integer'];
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    public function activeTenant(): HasOne
    {
        return $this->hasOne(Tenant::class)->where('status', 'aktif');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function syncOccupancyStatus(): void
    {
        $this->refresh();
        if ($this->status === 'perawatan') {
            return;
        }

        $this->update(['status' => $this->activeTenant()->exists() ? 'terisi' : 'tersedia']);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }

    public function facilityList(): array
    {
        $value = trim($this->facilities ?? '');
        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : array_values(array_filter(array_map('trim', preg_split('/[,;\r\n]+/', $value))));
    }
}
