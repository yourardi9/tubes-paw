<?php

namespace App\Models;

fitur-portal
use Illuminate\Database\Eloquent\Factories\HasFactory;
main
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
fitur-portal
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'room_id',
        'tenant_id',
        'reported_by_user_id',
        'category',
        'title',
        'description',
        'photo',
        'status',
        'admin_response',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
main
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function reporter(): BelongsTo
    {
fitur-portal
        return $this->belongsTo(
            User::class,
            'reported_by_user_id'
        );
        return $this->belongsTo(User::class, 'reported_by_user_id');
main
    }
}
