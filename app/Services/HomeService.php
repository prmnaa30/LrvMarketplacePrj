<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class HomeService
{
    public function getHomepageProducts(array $filters)
    {
        return Product::query()
            ->where('status', 'active')
            ->with(['category', 'productImage'])
            ->withAvg('reviews', 'rating')

            ->withExists([
                'onWishlistBy as is_favorited' => function ($q) {
                    $q->where('user_id', auth()->id());
                }
            ])

            ->when($filters['search'] ?? false, function ($query, $search) {
                $query->where('product_name', 'like', '%' . $search . '%');
            })

            // category filter
            ->when($filters['category_id'] ?? false, function ($query, $categoryId) {
                $allCategoryIds = $this->getRecursiveCategoryIds($categoryId);
                $query->whereIn('category_id', $allCategoryIds);
            })

            ->latest()
            ->paginate(12);
    }

    public function getCategoryDropdown(?Category $excluded = null)
    {
        $categories = Category::whereNull('parent_id')
            ->with('recursiveChildren')
            ->get();

        if ($excluded) {
            $excludeIds = $this->getRecursiveCategoryIds($excluded);
            $categories = $categories->whereNotIn('id', $excludeIds);
        }

        $list = [];
        $this->buildCategoryList($categories, $list);

        return $list;
    }

    // === Helper functions === //

    private function buildCategoryList(Collection $categories, array &$list, int $level = 0)
    {
        foreach ($categories as $category) {
            $list[] = [
                'id' => $category->id,
                'name' => $category->category_name,
                'parent_name' => $category->parent->category_name ?? '-',
                'level' => $level,
                'indented_name' => str_repeat('— ', $level) . $category->category_name,
            ];

            if ($category->recursiveChildren->isNotEmpty()) {
                $this->buildCategoryList($category->recursiveChildren, $list, $level + 1);
            }
        }
    }

    public function getRecursiveCategoryIds(Category $category)
    {
        $ids = [$category->id];
        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getRecursiveCategoryIds($child));
        }
        return $ids;
    }
}
