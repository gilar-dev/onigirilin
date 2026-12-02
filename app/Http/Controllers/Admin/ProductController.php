<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View { return view('admin.products.index', ['products' => Product::orderBy('sort_order')->orderBy('name')->paginate(15)]); }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View { return view('admin.products.form', ['product' => new Product()]); }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->saveProduct(new Product(), $request->validated());

        return redirect()->route('admin.products.index')->with('status', 'Varian berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): RedirectResponse { return redirect()->route('admin.products.edit', $product); }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View { return view('admin.products.form', compact('product')); }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->saveProduct($product, $request->validated());

        return redirect()->route('admin.products.index')->with('status', 'Varian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $path = DB::transaction(function () use ($product): ?string {
            $record = Product::lockForUpdate()->findOrFail($product->getKey());
            $record->delete();

            return $record->image_path;
        });
        $this->removeUpload($path);

        return redirect()->route('admin.products.index')->with('status', 'Varian dihapus.');
    }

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

        try {
            $previous = DB::transaction(function () use ($product, $data): ?string {
                $record = $product->exists ? Product::lockForUpdate()->findOrFail($product->getKey()) : $product;
                $previous = $record->image_path;
                $record->fill($this->data($data))->saveOrFail();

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

    private function removeUpload(?string $path): void
    {
        if ($path && preg_match('~^products/uploads/[a-zA-Z0-9]{40}\.(?:jpe?g|png|webp)$~D', $path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /** @param array<string, mixed> $data */
    private function data(array $data): array { $data['is_active'] = $data['is_active'] ?? false; $data['is_available'] = $data['is_available'] ?? false; $data['sort_order'] = $data['sort_order'] ?? 0; return $data; }
}
