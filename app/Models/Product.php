<?php

namespace App\Models;

use Illuminate\Contracts\Filesystem\Cloud;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'slug', 'short_description', 'description', 'price', 'image_path', 'is_active', 'is_available', 'sort_order'])]
class Product extends Model
{
    /**
     * Uploaded photos use the public disk's origin. Older catalog entries
     * store paths relative to the application's public directory.
     */
    public function photoUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'products/uploads/')) {
            $disk = Storage::disk('public');
            if (! $disk instanceof Cloud) {
                throw new \LogicException('Disk public harus mendukung URL publik untuk foto produk.');
            }

            return $disk->url($this->image_path);
        }

        return asset($this->image_path);
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_available', true);
    }

    protected function casts(): array
    {
        return ['price' => 'integer', 'is_active' => 'boolean', 'is_available' => 'boolean', 'sort_order' => 'integer'];
    }
}
