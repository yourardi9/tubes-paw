<?php
namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Payment extends Model
{
    use HasFactory;
    /**
      * @var list<string>
      */
    protected $fillable = [
        'invoice_number',
        'tenant_id',
        'room_id',
        'billing_month',
        'amount',
        'due_date',
        'payment_date',
        'payment_method',
        'proof_image',
        'status',
        'notes',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'due_date' => 'date',
            'payment_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    public function getFormattedBillingMonthAttribute(): string
    {
        try {
            return Carbon::createFromFormat('!Y-m', $this->billing_month)->locale('id')->translatedFormat('F Y');
        } catch (\Throwable) {
            return $this->billing_month;
        }
    }
}
