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
        // Data kamar dari fitur-kamar
        'room_type_id',
        'room_number',
        'floor',
        'size',
        'price',
        'status',
        'photo',
        'description',

        // Atribut yang sudah tersedia di main
        'name',
        'type',
        'capacity',
        'facilities',
    ];

    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'price' => 'integer',
            'capacity' => 'integer',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class)
            ->orderByDesc('check_in_date');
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

    public function syncOccupancyStatus(): void
    {
        $this->refresh();

        if (in_array($this->status, ['perbaikan', 'perawatan'], true)) {
            return;
        }

        $hasActiveTenant = $this->tenants()
            ->where('status', 'aktif')
            ->exists();

        $this->update([
            'status' => $hasActiveTenant ? 'terisi' : 'tersedia',
        ]);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format(
            (float) $this->price,
            0,
            ',',
            '.'
        );
    }

    public function facilityList(): array
    {
        $value = $this->facilities ?? '';

        if (is_array($value)) {
            return array_values(array_filter(
                array_map('trim', $value)
            ));
        }

        $value = trim((string) $value);
        $decoded = json_decode($value, true);

        return is_array($decoded)
            ? $decoded
            : array_values(array_filter(
                array_map(
                    'trim',
                    preg_split('/[,;\r\n]+/', $value)
                )
            ));
    }
}
