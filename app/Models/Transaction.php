<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIKEMAS = 'dikemas';

    public const STATUS_DIKIRIM = 'dikirim';

    public const STATUS_DITERIMA = 'diterima';

    public const STATUSES = [
        self::STATUS_MENUNGGU => 'Pesanan Diterima',
        self::STATUS_DIKEMAS => 'Sedang Dikemas',
        self::STATUS_DIKIRIM => 'Dalam Pengiriman',
        self::STATUS_DITERIMA => 'Pesanan Diterima Pembeli',
    ];

    public const PAYMENT_METHODS = [
        'QRIS',
        'Transfer Bank',
        'COD',
    ];

    protected $fillable = [
        'order_code',
        'product_id',
        'user_id',
        'customer_name',
        'shipping_address',
        'payment_method',
        'quantity',
        'total_price',
        'total_profit',
        'status',
        'estimated_arrival',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Buat kode pesanan unik berformat DW-YYYYNNNN.
     */
    public static function generateOrderCode(): string
    {
        $year = now()->format('Y');
        $sequence = (int) self::where('order_code', 'like', "DW-{$year}%")->count() + 1;

        do {
            $code = sprintf('DW-%s%04d', $year, $sequence);
            $sequence++;
        } while (self::where('order_code', $code)->exists());

        return $code;
    }

    public function statusStep(): int
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 1,
            self::STATUS_DIKEMAS => 2,
            self::STATUS_DIKIRIM => 3,
            self::STATUS_DITERIMA => 4,
            default => 2,
        };
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? 'Sedang Dikemas';
    }
}
