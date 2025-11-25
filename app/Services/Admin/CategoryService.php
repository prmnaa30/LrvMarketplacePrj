<?php

namespace App\Services\Admin;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request;

class CategoryService
{
    public function getIndentedCategories($perPage = 15)
    {
        $categories = Category::whereNull('parent_id')
            ->with('recursiveChildren')
            ->get();


        $list = [];
        $this->buildCategoryList($categories, $list);

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = array_slice($list, ($currentPage - 1) * $perPage, $perPage);
        $paginatedItems = new LengthAwarePaginator($currentItems, count($list), $perPage, $currentPage, [
            'path' => Request::url(),
            'query' => Request::query()
        ]);

        return $paginatedItems;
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

    public function createCategory(array $data)
    {
        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data)
    {
        return $category->update($data);
    }

    public function deleteCategory(Category $category)
    {
        return $category->delete();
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

?>
