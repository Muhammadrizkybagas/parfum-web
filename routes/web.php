<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $productsQuery = Product::query()->with(['category'])->where('name', 'like', '%'.request('product_name').'%');
    $categories = Category::query()->get();

    if (request('category_slug') != 0) {
        $categoryForFilter = $categories->filter(fn($category) => $category->slug == request('category_slug'))->first();

        $productsQuery = $productsQuery->where('category_id', $categoryForFilter->id);
    }

    $products = $productsQuery->get()->all();


    return view('home', [
        'title' => 'SCNT Parfum',
        'products' => $products,
        'categories' => $categories,
    ]);
})->name('home');
