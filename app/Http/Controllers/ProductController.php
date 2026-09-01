<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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

            'img' => $request->file('img')
                ? $request->file('img')->store('images', 'public')
                : null,

            'user_id' => Auth::id(),

        ]);


        return redirect()
            ->route('product.index')
            ->with(
                'successMessage',
                'Hai correttamente inserito il tuo prodotto'
            );
    }


    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }


    public function edit(Product $product)
    {
        if ($product->user_id != Auth::id()) {

            return redirect()
                ->route('homepage')
                ->with(
                    'errorMessage',
                    'Non puoi modificare questo prodotto'
                );
        }

        return view('product.edit', compact('product'));
    }


    public function update(ProductRequest $request, Product $product)
    {
        if ($product->user_id != Auth::id()) {

            return redirect()
                ->route('homepage')
                ->with(
                    'errorMessage',
                    'Non puoi modificare questo prodotto'
                );
        }


        $product->update([

            'title' => $request->title,

            'categories' => $request->categories,

            'price' => $request->price,

            'description' => $request->description,

        ]);


        if ($request->hasFile('img')) {

            if ($product->img) {
                Storage::disk('public')->delete($product->img);
            }


            $product->update([

                'img' => $request->file('img')
                    ->store('images', 'public'),

            ]);
        }


        return redirect()
            ->route('product.index')
            ->with(
                'successMessage',
                'Hai correttamente modificato il prodotto'
            );
    }


    public function destroy(Product $product)
    {
        if ($product->user_id != Auth::id()) {

            return redirect()
                ->route('homepage')
                ->with(
                    'errorMessage',
                    'Non puoi eliminare questo prodotto'
                );
        }


        if ($product->img) {

            Storage::disk('public')
                ->delete($product->img);
        }


        $product->delete();


        return redirect()
            ->route('product.index')
            ->with(
                'successMessage',
                'Hai correttamente eliminato il prodotto'
            );
    }
}