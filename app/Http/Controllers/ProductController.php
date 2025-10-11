<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductController extends Controller
{
    public function index()
    {
        $banners = Banner::where('banner_key', 'product')
            ->first();

        // Get all categories with their products (type: individual)
        $categories = ProductCategory::with(['products' => function ($query) {
            $query->where('type', 'individual')->latest();
        }])
            ->whereHas('products', function ($query) {
                $query->where('type', 'individual');
            })
            ->get();

        // Get products by type
        $individualProductsByCategory = [];
        foreach ($categories as $category) {
            $individualProductsByCategory[$category->id] = [
                'category' => $category,
                'products' => $category->products
            ];
        }

        // Get hampers products (regardless of category)
        $hampersProducts = Product::with('category')
            ->where('type', 'hampers')
            ->latest()
            ->get();

        // Get bundling products (regardless of category)
        $bundlingProducts = Product::with('category')
            ->where('type', 'bundling')
            ->latest()
            ->get();

        // Get all product types that exist
        $availableTypes = Product::select('type')
            ->distinct()
            ->pluck('type')
            ->toArray();

        return view('product', compact(
            'banners',
            'categories',
            'individualProductsByCategory',
            'hampersProducts',
            'bundlingProducts',
            'availableTypes'
        ));
    }

    /**
     * Get products by category
     */
    public function getByCategory($categoryId)
    {
        $category = ProductCategory::findOrFail($categoryId);
        $products = Product::where('category_id', $categoryId)
            ->latest()
            ->get();

        return response()->json([
            'category' => $category,
            'products' => $products
        ]);
    }

    /**
     * Get products by type
     */
    public function getByType($type)
    {
        $products = Product::with('category')
            ->where('type', $type)
            ->latest()
            ->get();

        return response()->json([
            'type' => $type,
            'products' => $products
        ]);
    }
}
