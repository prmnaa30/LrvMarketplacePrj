<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Admin\CategoryService;
use App\Services\Admin\ProductService;
use App\Services\Admin\VendorService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $vendorService;


    public function __construct(ProductService $productService, CategoryService $categoryService, VendorService $vendorService)
    {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->vendorService = $vendorService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'vendor_id']);

        $products = $this->productService->getFilteredProducts($filters, 18);

        $categories = $this->categoryService->getCategoryDropdown();

        $vendors = $this->vendorService->getVendorsDropdown();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'vendors' => $vendors
        ]);
    }

    public function destroy(Product $product)
    {
        try {

            $this->productService->deleteProduct($product);

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Product deleted successfully'
            ]);

            return redirect()->route('admin.products.index');
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);

            return redirect()->back();
        }
    }
}
