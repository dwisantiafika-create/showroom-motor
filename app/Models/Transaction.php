<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'motorcycle_id',
        'inquiry_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'payment_method',
        'selling_price',
        'down_payment',
        'installment_months',
        'status',
        'snap_token',
        'notes',
    ];

    protected $casts = [
        'selling_price' => 'integer',
        'down_payment' => 'integer',
        'installment_months' => 'integer',
    ];

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(Inquiry::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate invoice number: INV-YYYYMMDD-XXXX
     */
    public static function generateInvoice(): string
    {
        $date = now()->format('Ymd');
        $lastToday = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastToday ? (intval(substr($lastToday->invoice_number, -4)) + 1) : 1;

        return 'INV-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
