<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\Vendor\ProductService;
use App\Services\Admin\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductController extends Controller
{
    use AuthorizesRequests;

    protected $productService;
    protected $categoryService;

    public function __construct(
        ProductService $productService,
        CategoryService $categoryService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $products = $this->productService->getVendorProducts($request->all());

        $categories = $this->categoryService->getCategoryDropdown();

        return view('vendor.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = $this->categoryService->getCategoryDropdown();
        return view('vendor.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $this->productService->createProduct($request->validated());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Product created successfully'
            ]);

            return redirect()->route('vendor.products.index');

        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => 'Failed to create product: ' . $e->getMessage()
            ]);

            return redirect()->back()->withInput();
        }
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        $categories = $this->categoryService->getCategoryDropdown();
        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        try {
            $this->authorize('update', $product);

            $this->productService->updateProduct($product, $request->validated());

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Product updated successfully'
            ]);

            return redirect()->route('vendor.products.index');

        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => 'Failed to update product: ' . $e->getMessage()
            ]);

            return redirect()->back()->withInput();
        }
    }

    public function destroy(Product $product)
    {
        try {
            $this->authorize('delete', $product);

            $this->productService->deleteProduct($product);

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Product deleted successfully'
            ]);

            return back();

        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => 'Failed to delete product: ' . $e->getMessage()
            ]);

            return back();
        }
    }
}
