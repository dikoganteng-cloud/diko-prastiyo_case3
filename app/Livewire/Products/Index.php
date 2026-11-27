<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';

    public string $categoryFilter = 'all';

    public bool $showTrash = false;

    public bool $showForm = false;

    public ?int $editingProductId = null;

    public string $name = '';

    public string $sku = '';

    public string $productCategory = '';

    public string $price = '';

    public string $stock = '';

    public string $description = '';

    public function startCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function editProduct(int $id): void
    {
        $product = Product::findOrFail($id);

        $this->editingProductId = $product->id;
        $this->name = $product->name;
        $this->sku = $product->sku;
        $this->productCategory = $product->category;
        $this->price = (string) $product->price;
        $this->stock = (string) $product->stock;
        $this->description = $product->description ?? '';
        $this->showForm = true;
    }

    public function saveProduct(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'sku' => [
                'required',
                'string',
                'max:40',
                Rule::unique('products', 'sku')->ignore($this->editingProductId),
            ],
            'productCategory' => ['required', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = $this->editingProductId
            ? Product::findOrFail($this->editingProductId)
            : new Product;

        $product->name = $validated['name'];
        $product->sku = $validated['sku'];
        $product->category = $validated['productCategory'];
        $product->price = $validated['price'];
        $product->stock = $validated['stock'];
        $product->description = $validated['description'] ?: null;
        $product->save();

        $this->clearProductCache();
        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', message: 'Data produk berhasil disimpan.');
    }

    public function moveToTrash(int $id): void
    {
        Product::findOrFail($id)->delete();

        $this->clearProductCache();
        $this->dispatch('notify', message: 'Produk dipindahkan ke tempat sampah.');
    }

    public function restoreProduct(int $id): void
    {
        Product::onlyTrashed()->findOrFail($id)->restore();

        $this->clearProductCache();
        $this->dispatch('notify', message: 'Produk berhasil dipulihkan.');
    }

    public function forceDeleteProduct(int $id): void
    {
        Product::onlyTrashed()->findOrFail($id)->forceDelete();

        $this->clearProductCache();
        $this->dispatch('notify', message: 'Produk dihapus permanen.');
    }

    public function logout(): void
    {
        Auth::logout();

        app('session.store')->invalidate();
        app('session.store')->regenerateToken();

        $this->redirectRoute('login', navigate: true);
    }

    public function render()
    {
        $listKey = $this->showTrash ? 'products.list.v2.trashed' : 'products.list.v2.active';
        $query = $this->showTrash
            ? Product::onlyTrashed()
            : Product::query();

        $cachedProducts = Cache::remember(
            $listKey,
            now()->addSeconds(60),
            fn () => $query->orderByDesc($this->showTrash ? 'deleted_at' : 'created_at')->get()->toArray(),
        );

        $products = Product::hydrate($cachedProducts);
        $search = mb_strtolower(trim($this->search));
        $products = $products->filter(function (Product $product) use ($search) {
            $matchesSearch = $search === ''
                || str_contains(mb_strtolower($product->name), $search)
                || str_contains(mb_strtolower($product->sku), $search)
                || str_contains(mb_strtolower($product->category), $search);

            return $matchesSearch
                && ($this->categoryFilter === 'all' || $product->category === $this->categoryFilter);
        })->values();

        $statistics = Cache::remember('products.statistics', now()->addSeconds(60), fn () => [
            'total_products' => Product::count(),
            'total_stock' => (int) Product::sum('stock'),
            'low_stock' => Product::where('stock', '<', 5)->count(),
        ]);

        $categories = Cache::remember(
            'products.categories.v2',
            now()->addSeconds(60),
            fn () => Product::query()->distinct()->orderBy('category')->pluck('category')->all(),
        );

        return view('livewire.products.index', compact('products', 'statistics', 'categories'))
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }

    private function clearProductCache(): void
    {
        Cache::forget('products.list.v2.active');
        Cache::forget('products.list.v2.trashed');
        Cache::forget('products.categories.v2');
        Cache::forget('products.list.active');
        Cache::forget('products.list.trashed');
        Cache::forget('products.statistics');
        Cache::forget('products.categories');
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingProductId',
            'name',
            'sku',
            'productCategory',
            'price',
            'stock',
            'description',
        ]);
        $this->resetValidation();
    }
}
