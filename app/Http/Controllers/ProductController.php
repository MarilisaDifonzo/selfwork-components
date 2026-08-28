<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
      // public $products = [
    //     ['id'=>'1', 'title'=>'Coniglietti', 'categories'=>'Bomboniere', 'price'=>'A partire da €3,50', 'img'=>'/media/prodotti/coniglietti.jpg', 'description'=>'Coniglietti in gesso perfetti per ricordino nascita o bomboniera battesimo'],
    //     ['id'=>'2', 'title'=>'Cubo sensoriale', 'categories'=>'Giochi per bambini', 'price'=>'A partire da €25', 'img'=>'/media/prodotti/cubo.jpg', 'description'=>'Cubo sensiorale con tessuti certificati oeko-tex, adatto a neonati, personalizzabile con tessuti materici, dispositivi sonori, massaggia gengive,...'],
    //     ['id'=>'3', 'title'=>'Fiocco nascita', 'categories'=>'Eventi', 'price'=>'A partire da €50', 'img'=>'/media/prodotti/fiocco.nascita.jpg', 'description'=>'Fiocco nascita in pannolenci e tricotin, personalizzabile in forme e colori'],
    //     ['id'=>'4', 'title'=>'Palline di Natale', 'categories'=>'Natale', 'price'=>'A partire da €5', 'img'=>'/media/prodotti/palline.natale.jpg', 'description'=>'Palline in plexiglass personalizzabili'],
    //     ['id'=>'5', 'title'=>'Torta scenografica', 'categories'=>'Eventi', 'price'=>'A partire da €50', 'img'=>'/media/prodotti/torta.jpg', 'description'=>'Torta scenografica realizzata in gomma eva, realizzabile a tema e a più piani'],
    //     ['id'=>'6', 'title'=>'Tovagliette colazione', 'categories'=>'Oggettistica', 'price'=>'A partire da €6', 'img'=>'/media/prodotti/tovagliette.jpg', 'description'=>'Tovagliette per la tavola con scritte a piacere, no disegni']
    // ];   
    
    public function productList(){
        $products = Product::all();
    return view('product.products', ['products' => $products]);
    }

    // public function productDetails($id) {
    //      foreach($this->products as $product){
    //          if($id == $product['id']){
    //         return view('product.product-details', ['product'=>$product]);
    //         }
    //      }
    // }

    public function create() {
        return view('product.create');
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create([
            'title' => $request->title,
            'categories' => $request->categories,
            'img' => $request->file('img')->store('images', 'public')
        ]);
        
            return redirect()->route('homepage')->with('successMessage', 'Hai correttamente inserito il tuo prodotto');

    }

    
}
