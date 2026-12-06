<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BundleRequest;
use App\Models\Bundle;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BundleController extends Controller
{
    public function index(): View
    {
        return view('admin.bundles.index', ['bundles' => Bundle::with('products')->latest('id')->paginate(12)]);
    }

    public function create(): View
    {
        return $this->form(new Bundle(['is_active' => true]));
    }

    public function edit(Bundle $bundle): View
    {
        return $this->form($bundle->load('products'));
    }

    public function store(BundleRequest $request): RedirectResponse
    {
        $bundle = new Bundle;
        $bundle->slug = Str::limit(Str::slug($request->validated('name')), 120, '').'-'.Str::lower((string) Str::ulid());

        return $this->save($bundle, $request);
    }

    public function update(BundleRequest $request, Bundle $bundle): RedirectResponse
    {
        return $this->save($bundle, $request);
    }

    /**
     * Lock the parent before syncing its items so concurrent edits cannot
     * combine the price from one submission with the selection from another.
     */
    private function save(Bundle $bundle, BundleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($bundle, $request): void {
            if ($bundle->exists) {
                $bundle = Bundle::whereKey($bundle->id)->lockForUpdate()->firstOrFail();
            }
            $bundle->fill($request->safe()->except('products'))->save();
            $bundle->products()->sync($request->validated('products'));
        });

        return to_route('admin.bundles.index')->with('status', 'Paket bundle berhasil disimpan.');
    }

    private function form(Bundle $bundle): View
    {
        return view('admin.bundles.form', [
            'bundle' => $bundle,
            'products' => Product::visible()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }
}
