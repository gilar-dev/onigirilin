<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_publish_keep_replace_and_delete_a_product_photo(): void
    {
        $disk = Storage::fake('public', ['url' => 'https://photos.example.test']);
        $this->withoutVite()->actingAs(User::factory()->create(['role' => 'admin']));
        $data = ['name' => 'Chicken Mayo', 'slug' => 'chicken-mayo', 'price' => 7000, 'is_active' => 1, 'is_available' => 1];

        $image = file_get_contents(public_path('images/onigiri-packaging.jpg'));
        $this->post(route('admin.products.store'), $data + ['photo' => UploadedFile::fake()->createWithContent('first.jpg', $image)])
            ->assertSessionHasNoErrors();
        $product = Product::sole();
        $original = $product->image_path;
        $disk->assertExists($original);
        $this->get(route('admin.products.edit', $product))->assertOk()
            ->assertSee('src="https://photos.example.test/'.$original.'"', false);
        $this->get('/')->assertOk()->assertSee($disk->url($original));

        $edit = route('admin.products.update', $product);
        $this->put($edit, $data)->assertSessionHasNoErrors();
        $this->assertSame($original, $product->refresh()->image_path);
        $this->put($edit, $data + ['photo' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain')])
            ->assertSessionHasErrors('photo');
        $oversized = UploadedFile::fake()->createWithContent('large.jpg', $image)->size(2049);
        $this->put($edit, $data + ['photo' => $oversized])->assertSessionHasErrors('photo');
        $disk->assertExists($original);
        $this->put($edit, $data + ['photo' => UploadedFile::fake()->createWithContent('next.jpg', $image)])->assertSessionHasNoErrors();
        $replacement = $product->refresh()->image_path;
        $disk->assertMissing($original);
        $disk->assertExists($replacement);

        $this->delete(route('admin.products.destroy', $product))->assertRedirect();
        $disk->assertMissing($replacement);
    }
}
