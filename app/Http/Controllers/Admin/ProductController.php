<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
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
    public function store(StoreProductRequest $request): RedirectResponse { Product::create($this->data($request->validated())); return redirect()->route('admin.products.index')->with('status', 'Varian berhasil ditambahkan.'); }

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
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse { $product->update($this->data($request->validated())); return redirect()->route('admin.products.index')->with('status', 'Varian berhasil diperbarui.'); }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse { $product->delete(); return redirect()->route('admin.products.index')->with('status', 'Varian dihapus.'); }

    /** @param array<string, mixed> $data */
    private function data(array $data): array { $data['is_active'] = $data['is_active'] ?? false; $data['is_available'] = $data['is_available'] ?? false; $data['sort_order'] = $data['sort_order'] ?? 0; return $data; }
}
