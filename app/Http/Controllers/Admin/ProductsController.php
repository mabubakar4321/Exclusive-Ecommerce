<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->orderByDesc('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('product_code', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->query('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $products   = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.pages.products.index', [
            'products'       => $products,
            'categories'     => $categories,
            'filterCategory' => $categorySlug,
            'filterStatus'   => $status,
            'searchQuery'    => $search,
        ]);
    }

    public function create()
    {
        return view('admin.pages.products.create', [
            'categories' => Category::orderBy('name')->get(),
            'product'    => new Product(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['images'] = $this->handleImageUploads($request);

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('admin.pages.products.edit', [
            'categories' => Category::orderBy('name')->get(),
            'product'    => $product,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product->id);

        $existingImages = (array) $request->input('existing_images', []);
        $newImages      = $this->handleImageUploads($request);

        $allPaths = array_values(array_merge($existingImages, $newImages));

        foreach (($product->images ?? []) as $oldPath) {
            if (!in_array($oldPath, $existingImages, true)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $data['images'] = $allPaths;
        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        foreach (($product->images ?? []) as $path) {
            Storage::disk('public')->delete($path);
        }
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'product_code'       => ['required', 'string', 'max:100', Rule::unique('products', 'product_code')->ignore($ignoreId)],
            'sku'                => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($ignoreId)],
            'brand'              => ['nullable', 'string', 'max:100'],
            'category_id'        => ['nullable', 'exists:categories,id'],
            'status'             => ['required', Rule::in(['active', 'pending', 'draft', 'archived'])],
            'description'        => ['nullable', 'string'],
            'base_price'         => ['required', 'numeric', 'min:0'],
            'cost_price'         => ['nullable', 'numeric', 'min:0'],
            'available_quantity' => ['required', 'integer', 'min:0'],
            'min_stock_alert'    => ['nullable', 'integer', 'min:0'],
            'inventory_location' => ['nullable', 'string', 'max:255'],
            'tags'               => ['nullable', 'array'],
            'tags.*'             => ['string', 'max:60'],
            'variants'           => ['nullable', 'array'],
            'variants.*.type'    => ['nullable', 'string', 'max:60'],
            'variants.*.values'  => ['nullable', 'array'],
            'variants.*.values.*'=> ['string', 'max:60'],
            'featured_tags'      => ['nullable', 'array'],
            'featured_tags.*'    => [Rule::in(array_keys(Product::FEATURED_OPTIONS))],
            'images.*'           => ['file', 'image', 'max:4096'],
        ]);

        $data['tags'] = array_values(array_filter($data['tags'] ?? [], fn($t) => trim($t) !== ''));

        $variants = [];
        foreach (($data['variants'] ?? []) as $v) {
            $type   = trim((string)($v['type'] ?? ''));
            $values = array_values(array_filter($v['values'] ?? [], fn($x) => trim($x) !== ''));
            if ($type !== '' && !empty($values)) {
                $variants[] = ['type' => $type, 'values' => $values];
            }
        }
        $data['variants'] = $variants;

        $data['min_stock_alert'] = $data['min_stock_alert'] ?? 0;

        unset($data['images']);

        return $data;
    }

    private function handleImageUploads(Request $request): array
    {
        $paths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $paths[] = $file->store('products', 'public');
                }
            }
        }
        return $paths;
    }
}