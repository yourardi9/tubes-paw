<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'name',
        'email',
        'phone',
        'id_card_number',
        'origin_address',
        'emergency_contact',
        'ktp_original_filename',
        'ktp_encrypted_filename',
        'check_in_date',
        'check_out_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)
            ->orderByDesc('billing_month');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class)
            ->orderByDesc('created_at');
    }
}
