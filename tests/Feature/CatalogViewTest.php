<?php

namespace Tests\Feature;

use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_pages_can_be_opened_without_data(): void
    {
        $this->withoutVite();
        $this->get('/products')->assertOk()->assertViewIs('storefront.products.index')
            ->assertSee('Belum ada varian')->assertSee(route('bundles.index'));
        $this->get('/bundles')->assertOk()->assertViewIs('storefront.bundles.index')
            ->assertSee('Belum ada paket bundle')->assertSee(route('products.index'));
    }

    public function test_catalog_pages_render_supplied_products_and_bundle_quantities(): void
    {
        $this->withoutVite();
        $product = new Product(['name' => 'Creamy Egg', 'price' => 6000]);
        $this->view('storefront.products.index', ['products' => collect([$product])])
            ->assertSee('Creamy Egg')->assertSee('Rp6.000');

        $product->setRelation('pivot', new Pivot(['quantity' => 2]));
        $chicken = new Product(['name' => 'Chicken Mayo']);
        $chicken->setRelation('pivot', new Pivot(['quantity' => 1]));
        $bundle = new Bundle(['name' => 'Paket Jogja', 'bundle_price' => 18000]);
        $bundle->setRelation('products', collect([$product, $chicken]));
        $this->view('storefront.bundles.index', ['bundles' => collect([$bundle])])
            ->assertSee('Paket Jogja')->assertSee('2 × Creamy Egg + Chicken Mayo')->assertSee('Rp18.000');
    }
}
