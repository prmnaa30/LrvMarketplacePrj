<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Product;

class ProductService
{
    public function getFilteredProducts(array $filters, int $perPage = 20)
    {
        return Product::query()
            ->with(['vendor', 'category'])

            // search filter
            ->when($filters['search'] ?? false, function ($query, $search) {
                $query->where('product_name', 'like', '%' . $search . '%');
            })

            // category filter
            ->when($filters['category_id'] ?? false, function ($query, $categoryId) {
                $allCategoryIds = $this->getAllRecursiveCategoryIds($categoryId);
                $query->whereIn('category_id', $allCategoryIds);
            })

            // vendor filter
            ->when($filters['vendor_id'] ?? false, function ($query, $vendorId) {
                $query->where('vendor_id', $vendorId);
            })

            ->latest()

            ->paginate($perPage);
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

?>
