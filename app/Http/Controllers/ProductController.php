<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function productList()
    {
        $products = Product::all();

        return view('product.products', [
            'products' => $products
        ]);
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create([
            'title' => $request->title,
            'categories' => $request->categories,
            'img' => $request->file('img')->store('images', 'public')
        ]);

        return redirect()
            ->route('homepage')
            ->with('successMessage', 'Hai correttamente inserito il tuo prodotto');
    }
}