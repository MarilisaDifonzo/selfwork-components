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

//     public function inserisciProdotti()
// {
//     Product::insert([
//         ['id' => 1, 'title' => 'Coniglietti', 'categories' => 'Bomboniere', 'price' => 3.50, 'description' => 'Coniglietti per nascita o battesimo', 'img' => 'media/prodotti/coniglietti.jpg'],
//         ['id' => 2, 'title' => 'Cubo sensoriale', 'categories' => 'Giochi per bambini', 'price' => 25, 'description' => 'Cubo sensoriale con materiali certificati', 'img' => 'media/prodotti/cubo.jpg'],
//         ['id' => 3, 'title' => 'Fiocco nascita', 'categories' => 'Eventi', 'price' => 50, 'description' => 'Fiocco nascita in pannolenci', 'img' => 'media/prodotti/fiocco.nascita.jpg'],
//         ['id' => 4, 'title' => 'Palline di Natale', 'categories' => 'Natale', 'price' => 5, 'description' => 'Palline personalizzabili', 'img' => 'media/prodotti/palline.natale.jpg'],
//         ['id' => 5, 'title' => 'Torta scenografica', 'categories' => 'Eventi', 'price' => 50, 'description' => 'Torta scenografica in gomma eva', 'img' => 'media/prodotti/torta.jpg'],
//         ['id' => 6, 'title' => 'Tovagliette colazione', 'categories' => 'Oggettistica', 'price' => 6, 'description' => 'Tovagliette con scritte a piacere', 'img' => 'media/prodotti/tovagliette.jpg'],
//     ]);
// }

    public function store(ProductRequest $request)
    {
        $product = Product::create([
            'title' => $request->title,
            'categories' => $request->categories,
            'price' => $request->price,
            'description' => $request->description,
            'img' => $request->file('img')->store('images', 'public'),
            'user_id'=> Auth::user()->id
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
    { if (product->user_id == Auth::user()->id) { 
        $product->delete();
        return redirect()->route('homepage')->with('successMessage', 'Hai correttamente eliminato il prodotto');
        }else {
            return redirect()->route('homepage')->with('errorMessage', 'Non puoi vedere questa pagina');
        }
    }
}