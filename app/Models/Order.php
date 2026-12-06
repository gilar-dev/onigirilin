<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['order_number', 'customer_id', 'status', 'fulfillment_type', 'scheduled_for', 'delivery_address', 'payment_method', 'payment_status', 'subtotal', 'discount_total', 'grand_total', 'customer_note', 'admin_note', 'paid_at'])]
class Order extends Model
{
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function casts(): array
    {
        return ['scheduled_for' => 'datetime', 'paid_at' => 'datetime', 'subtotal' => 'integer', 'discount_total' => 'integer', 'grand_total' => 'integer'];
    }
}
