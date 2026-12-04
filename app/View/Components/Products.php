<?php

declare(strict_types=1);

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class Products extends Component
{
    public Collection $products;

    public function __construct()
    {
        $this->products = Product::visible()->orderBy('sort_order')->orderBy('name')->get();
    }

    public function render(): View|Closure|string
    {

        return view('components.products');
    }
}
