<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'customer_id', 'display_name', 'display_location', 'rating', 'comment', 'status', 'is_featured', 'approved_by', 'approved_at'])]
class Review extends Model
{
    /**
     * Break ties by ID so reviews approved at the same time keep a stable
     * order across the homepage and paginated directory.
     *
     * @param  Builder<Review>  $query
     * @return Builder<Review>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'approved')
            ->orderByDesc('is_featured')->latest('approved_at')->orderByDesc('id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_featured' => 'boolean', 'approved_at' => 'datetime'];
    }
}
