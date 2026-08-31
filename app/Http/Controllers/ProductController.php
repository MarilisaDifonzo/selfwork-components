<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('product.index', compact('products'));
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
            'price' => $request->price,
            'description' => $request->description,
            'img' => $request->file('img')->store('images', 'public')
        ]);

        return redirect()
            ->route('homepage')
            ->with('successMessage', 'Hai correttamente inserito il tuo prodotto');
    }

    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        if ($product->useri_id == Auth::user()->id) {

            $product->update([
                'title' => $request->title,
                'categories' => $request->categories,
                'price' => $request->price,
                'description' => $request->description,
            ]);

            if ($request->hasFile('img')) {
                $request->validate([
                    'img' => 'image'
                ]);

                $product->update([
                    'img' => $request->file('img')->store('images', 'public')
                ]);
            }

            return redirect()
                ->route('homepage')
                ->with('successMessage', 'Hai correttamente modificato il prodotto');

        } else {

            return redirect()
                ->route('homepage')
                ->with('errorMessage', 'Non puoi vedere questa pagina');
        }
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('homepage')->with('successMessage', 'Hai correttamente eliminato il prodotto');
    }
}