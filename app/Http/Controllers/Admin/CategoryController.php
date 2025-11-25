<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\Admin\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = $this->categoryService->getIndentedCategories();

        return view('admin.categories.index', [
            'categories' => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryOptions = $this->categoryService->getCategoryDropdown();

        return view('admin.categories.create', [
            'categoryOptions' => $categoryOptions
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        try {
            $this->categoryService->createCategory($request->validated());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Category created successfully'
            ]);

            return redirect()->route('admin.categories.index');
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'danger',
                'message' => $e->getMessage()
            ]);

            return redirect()->back();
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $categoryOptions = $this->categoryService->getCategoryDropdown($category);

        return view('admin.categories.edit', [
            'category' => $category,
            'categoryOptions' => $categoryOptions
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        try {
            $this->categoryService->updateCategory($category, $request->validated());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Category updated successfully',
            ]);

            return redirect()->route('admin.categories.index');
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'danger',
                'message' => $e->getMessage()
            ]);

            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $this->categoryService->deleteCategory($category);

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Category deleted successfully',
            ]);

            return redirect()->route('admin.categories.index');
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'danger',
                'message' => $e->getMessage()
            ]);

            return redirect()->back();
        }
    }
}
