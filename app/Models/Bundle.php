<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'bundle_price', 'image_path', 'is_active', 'starts_at', 'ends_at', 'sort_order'])]
class Bundle extends Model
{
    /** A bundle is available only while every item can be ordered. */
    public function scopeVisible(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->has('products', '>=', 2)
            ->whereDoesntHave('products', fn (Builder $products): Builder => $products
                ->where('is_active', false)->orWhere('is_available', false))
            ->where(fn (Builder $dates): Builder => $dates->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $dates): Builder => $dates->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'bundle_items')->withPivot('quantity')->withTimestamps();
    }

    public function items(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    protected function casts(): array
    {
        return ['bundle_price' => 'integer', 'is_active' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'sort_order' => 'integer'];
    }
}
