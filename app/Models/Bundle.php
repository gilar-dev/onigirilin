<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'bundle_price', 'image_path', 'is_active', 'starts_at', 'ends_at', 'sort_order'])]
class Bundle extends Model
{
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
