<?php

namespace Tests\Feature;

use App\Models\Bundle;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBundleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_and_change_a_bundle_with_an_independent_price(): void
    {
        $this->withoutVite();
        $this->get('/admin/bundles')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach (['Mayo', 'Egg', 'Salted'] as $name) {
            $products[] = Product::create(['name' => $name, 'slug' => strtolower($name), 'price' => 7000, 'is_active' => true, 'is_available' => true]);
        }
        [$first, $second, $third] = $products;
        $data = ['name' => 'Duo Jogja', 'bundle_price' => 12500, 'is_active' => 1];
        $this->get('/admin/bundles/create')->assertOk()->assertSee('Mayo');
        foreach ([[$first->id], [$first->id, $first->id]] as $invalid) {
            $this->post('/admin/bundles', $data + ['products' => $invalid])->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('bundles', 0);
        $this->post('/admin/bundles', $data + ['products' => [$first->id, $second->id]])->assertRedirect('/admin/bundles');
        $bundle = Bundle::sole();
        $this->delete(route('admin.products.destroy', $first))->assertSessionHasErrors('product');
        $this->assertModelExists($first);
        $this->get('/admin/bundles')->assertOk()->assertSee('Duo Jogja');
        $this->get(route('admin.bundles.edit', $bundle))->assertOk()->assertSee('Duo Jogja');
        $this->get('/')->assertOk()->assertSee('Duo Jogja')->assertSee('Rp12.500');
        $data['bundle_price'] = 13500;
        $this->put(route('admin.bundles.update', $bundle), $data + ['products' => [$first->id, $third->id]])->assertRedirect();
        $this->assertDatabaseMissing('bundle_items', ['bundle_id' => $bundle->id, 'product_id' => $second->id]);
        $this->get('/')->assertOk()->assertSee('Rp13.500');
        $third->update(['is_available' => false]);
        $this->post('/admin/bundles', $data + ['products' => [$first->id, $third->id]])->assertSessionHasErrors('products.1');
        $this->get('/')->assertOk()->assertDontSee('Duo Jogja');
    }
}
