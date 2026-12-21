<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'phone',
        'address',
        'district',
        'thana',
        'subtotal',
        'delivery_charge',
        'total',
        'payment_method',
        'status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'delivery_charge' => 'integer',
        'total' => 'integer',
    ];

    public const STATUSES = [
        'pending' => 'পেন্ডিং',
        'confirmed' => 'কনফার্মড',
        'shipped' => 'শিপড',
        'delivered' => 'ডেলিভারড',
        'cancelled' => 'বাতিল',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getProductsSummaryAttribute(): string
    {
        return $this->items
            ->map(fn (OrderItem $i) => "{$i->product_title} ({$i->product_weight}) × {$i->quantity}")
            ->implode(', ');
    }

    public function getTotalPacksAttribute(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function getWhatsappUrlAttribute(): string
    {
        $clean = preg_replace('/\D+/', '', $this->phone);
        if (str_starts_with($clean, '0')) {
            $clean = '88'.$clean;
        }
        $msg = "আসসালামু আলাইকুম {$this->customer_name}, সতেজ খাদ্য থেকে আপনার অর্ডার #{$this->order_number} (মোট ৳{$this->total}) কনফার্ম করার জন্য যোগাযোগ করছি।";

        return "https://wa.me/{$clean}?text=".urlencode($msg);
    }
}
