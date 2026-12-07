<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::orderBy('sort_order')->orderBy('name')->paginate(15)
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->saveProduct(new Product, $request->validated());

        return redirect()->route('admin.products.index')->with('status', 'Varian berhasil ditambahkan.');
    }

    /**
     * The edit form also serves as the product detail page in the admin panel.
     */
    public function show(Product $product): RedirectResponse
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->saveProduct($product, $request->validated());

        return redirect()->route('admin.products.index')->with('status', 'Varian berhasil diperbarui.');
    }

    /**
     * Delete the upload only after the database accepts the deletion.
     * A product referenced by a bundle must keep its photo.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $path = DB::transaction(function () use ($product): ?string {
            $record = Product::lockForUpdate()->findOrFail($product->getKey());
            if ($record->bundleItems()->exists()) {
                throw ValidationException::withMessages(['product' => 'Varian masih digunakan dalam paket. Ubah isi paket terlebih dahulu.']);
            }

            $record->delete();

            return $record->image_path;
        });
        $this->removeUpload($path);

        return redirect()->route('admin.products.index')->with('status', 'Varian dihapus.');
    }

    /**
     * File storage cannot roll back with the database. Discard the new upload
     * on failure and keep the previous photo until the transaction commits.
     *
     * @param  array{
     *     name: string, slug: string, price: int|string,
     *     photo?: UploadedFile|null,
     *     short_description?: string|null, description?: string|null,
     *     is_active?: bool|int|string, is_available?: bool|int|string,
     *     sort_order?: int|string|null
     * }  $data
     */
    private function saveProduct(Product $product, array $data): void
    {
        $photo = $data['photo'] ?? null;
        unset($data['photo']);
        $path = $photo?->store('products/uploads', 'public');
        if ($path === false) {
            throw ValidationException::withMessages(['photo' => 'Foto gagal disimpan. Silakan coba lagi.']);
        }
        if ($path !== null) {
            $data['image_path'] = $path;
        }

        $data['is_active'] ??= false;
        $data['is_available'] ??= false;
        $data['sort_order'] ??= 0;

        try {
            $previous = DB::transaction(function () use ($product, $data): ?string {
                $record = $product->exists ? Product::lockForUpdate()->findOrFail($product->getKey()) : $product;
                $previous = $record->image_path;
                $record->fill($data)->saveOrFail();

                return $previous;
            });
        } catch (\Throwable $exception) {
            $this->removeUpload($path);
            throw $exception;
        }

        if ($path !== null) {
            $this->removeUpload($previous);
        }
    }

    /**
     * Only generated upload names are safe to remove. Catalog assets may be shared.
     */
    private function removeUpload(?string $path): void
    {
        if ($path && preg_match('~^products/uploads/[a-zA-Z0-9]{40}\.(?:jpe?g|png|webp)$~D', $path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
