<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $homeService;

    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }

    public function index(Request $request)
    {
        $products = $this->homeService->getHomepageProducts($request->all());

        $categories = $this->homeService->getCategoryDropdown();

        return view('home', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
