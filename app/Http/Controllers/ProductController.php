<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function attachCategoryImages($categories) {
        foreach ($categories as $category) {
            $category->image = match ($category->name) {
                'Women' => asset('images/img-w.jpg'),
                'Men'   => asset('images/man-r-img.jpg'),
                default => asset('images/kid-r-img.jpg'),
            };
        }

        return $categories;
    }

    public function getLastThreeProducts() {
        $last_products = Product::with('brand')->orderBy('created_at', 'desc')->take(8)->get();
        $categories = $this->attachCategoryImages(Category::withCount('products')->get());

        return view('index', compact('last_products', 'categories'));
    }

    public function products() {
        $products = Product::with('brand')->paginate(20);
        // $categories = Category::withCount('products')->get();
        $categories = $this->attachCategoryImages(Category::withCount('products')->get());

        return view('products.products', compact('products', 'categories'));
    }

    public function product($id) {
        $product = Product::with('category', 'brand')->findOrFail($id);
        $related_products = Product::where('brand_id', $product->brand_id)
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->take(6)
            ->get();

        $categories = $this->attachCategoryImages(Category::withCount('products')->get());

        return view('products.product', compact('product', 'related_products', 'categories'));
    }

    public function showCategory($categoryName) {
        $category = Category::where('name', 'LIKE', $categoryName)->firstOrFail();
        $products = Product::where('category_id', $category->id)->paginate(20);
        $categories = $this->attachCategoryImages(Category::withCount('products')->get());

        return view('products.category-products', compact('products', 'category', 'categories'));
    }

    public function showBrand($brandName) {
        $brand = Brand::where('name', 'LIKE', $brandName)->firstOrFail();
        $total_brand_product = Product::where('brand_id', $brand->id)->count();
        $products = Product::where('brand_id', $brand->id)->paginate(20);
        $categories = $this->attachCategoryImages(Category::withCount('products')->get());
        $brands = Brand::withCount('products')->get();

        return view('products.brand-products', compact('products', 'brand', 'categories', 'total_brand_product'));
    }
}
