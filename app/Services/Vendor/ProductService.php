<?php

namespace App\Services\Vendor;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function getVendorProducts(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $vendorId = Auth::user()->userable_id;

        return Product::query()
            ->where('vendor_id', $vendorId)
            ->with(['category', 'orderItems'])
            ->when($filters['search'] ?? false, function ($q, $search) {
                $q->where('name', 'like', '%' . $search . '%');
            })
            ->when($filters['category_id'] ?? false, function ($q, $categoryId) {
                $allCategoryIds = $this->getAllRecursiveCategoryIds($categoryId);
                $q->whereIn('category_id', $allCategoryIds);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function createProduct(array $data)
    {
        $data['vendor_id'] = Auth::user()->userable_id;

        $imageFile = $data['image'];

        if (isset($imageFile)) {
            $path = $imageFile->store('images', 'public');
        }

        $product = Product::create($data);

        if (isset($path)) {
            $product->productImages()->create(['image_path' => $path]);
        }

        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);

        if (isset($data['image'])) {
            $path = $data['image']->store('products', 'public');
            $product->images()->delete();
            $product->images()->create(['path' => $path]);
        }

        return $product;
    }

    public function deleteProduct(Product $product)
    {
        return $product->delete();
    }

    // === Helper functions === //

    private function getAllRecursiveCategoryIds($categoryId)
    {
        $category = Category::with('recursiveChildren')->find($categoryId);

        if (!$category) {
            return [];
        }

        $ids = [$category->id];
        $this->getChildrenIds($category, $ids);

        return $ids;
    }

    private function getChildrenIds(Category $category, array &$ids)
    {
        foreach ($category->recursiveChildren as $child) {
            $ids[] = $child->id;
            if ($child->recursiveChildren->isNotEmpty()) {
                $this->getChildrenIds($child, $ids);
            }
        }
    }
}
