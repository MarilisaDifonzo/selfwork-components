<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/chi-sono', function(){
    $users = [
         ['name'=> 'Marilisa', 'surname'=> 'Difonzo', 'role'=>'Responsabile vendite'],
         ['name'=> 'Mari', 'surname'=> 'Difonzo', 'role'=>'Artigiana'],
         ['name'=> 'Mary', 'surname'=> 'Difonzo', 'role'=>'Fotografa']
    ];
    return view('about-me', ['users'=>$users]);
})->name('aboutMe');

Route::get('/chi-sono/details/{name}', function($name){
    $users = [
        ['name'=> 'Marilisa', 'surname'=> 'Difonzo', 'role'=>'Responsabile vendite'],
         ['name'=> 'Mari', 'surname'=> 'Difonzo', 'role'=>'Artigiana'],
         ['name'=> 'Mary', 'surname'=> 'Difonzo', 'role'=>'Fotografa']
    ];
    foreach($users as $user){
        if($name == $user['name']){
            return view('about-me-details', ['user'=>$user]);
        }
    }
})->name('aboutMeDetails');

Route::get('/contatti', function(){
    return view('contacts');
})->name('contacts');

Route::get('/products', function(){
    $products = [
        ['id'=>'1', 'title'=>'Coniglietti', 'categories'=>'Bomboniere', 'price'=>'A partire da €3,50', 'img'=>'/media/prodotti/coniglietti.jpg', 'description'=>'Coniglietti in gesso perfetti per ricordino nascita o bomboniera battesimo'],
        ['id'=>'2', 'title'=>'Cubo sensoriale', 'categories'=>'Giochi per bambini', 'price'=>'A partire da €25', 'img'=>'/media/prodotti/cubo.jpg', 'description'=>'Cubo sensiorale con tessuti certificati oeko-tex, adatto a neonati, personalizzabile con tessuti materici, dispositivi sonori, massaggia gengive,...'],
        ['id'=>'3', 'title'=>'Fiocco nascita', 'categories'=>'Eventi', 'price'=>'A partire da €50', 'img'=>'/media/prodotti/fiocco.nascita.jpg', 'description'=>'Fiocco nascita in pannolenci e tricotin, personalizzabile in forme e colori'],
        ['id'=>'4', 'title'=>'Palline di Natale', 'categories'=>'Natale', 'price'=>'A partire da €5', 'img'=>'/media/prodotti/palline.natale.jpg', 'description'=>'Palline in plexiglass personalizzabili'],
        ['id'=>'5', 'title'=>'Torta scenografica', 'categories'=>'Eventi', 'price'=>'A partire da €50', 'img'=>'/media/prodotti/torta.jpg', 'description'=>'Torta scenografica realizzata in gomma eva, realizzabile a tema e a più piani'],
        ['id'=>'6', 'title'=>'Tovagliette colazione', 'categories'=>'Oggettistica', 'price'=>'A partire da €6', 'img'=>'/media/prodotti/tovagliette.jpg', 'description'=>'Tovagliette per la tavola con scritte a piacere, no disegni']
    ];
    return view('product.products', ['products'=>$products]);
})->name('product.list');

Route::get('/product/details/{id}', function($id) {
      $products = [
        ['id'=>'1', 'title'=>'Coniglietti', 'categories'=>'Bomboniere', 'price'=>'A partire da €3,50', 'img'=>'/media/prodotti/coniglietti.jpg', 'description'=>'Coniglietti in gesso perfetti per ricordino nascita o bomboniera battesimo'],
        ['id'=>'2', 'title'=>'Cubo sensoriale', 'categories'=>'Giochi per bambini', 'price'=>'A partire da €25', 'img'=>'/media/prodotti/cubo.jpg', 'description'=>'Cubo sensiorale con tessuti certificati oeko-tex, adatto a neonati, personalizzabile con tessuti materici, dispositivi sonori, massaggia gengive,...'],
        ['id'=>'3', 'title'=>'Fiocco nascita', 'categories'=>'Eventi', 'price'=>'A partire da €50', 'img'=>'/media/prodotti/fiocco.nascita.jpg', 'description'=>'Fiocco nascita in pannolenci e tricotin, personalizzabile in forme e colori'],
        ['id'=>'4', 'title'=>'Palline di Natale', 'categories'=>'Natale', 'price'=>'A partire da €5', 'img'=>'/media/prodotti/palline.natale.jpg', 'description'=>'Palline in plexiglass personalizzabili'],
        ['id'=>'5', 'title'=>'Torta scenografica', 'categories'=>'Eventi', 'price'=>'A partire da €50', 'img'=>'/media/prodotti/torta.jpg', 'description'=>'Torta scenografica realizzata in gomma eva, realizzabile a tema e a più piani'],
        ['id'=>'6', 'title'=>'Tovagliette colazione', 'categories'=>'Oggettistica', 'price'=>'A partire da €6', 'img'=>'/media/prodotti/tovagliette.jpg', 'description'=>'Tovagliette per la tavola con scritte a piacere, no disegni']
    ];
 foreach($products as $product){
        if($id == $product['id']){
            return view('product.product-details', ['product'=>$product]);
        }
    }
})->name('product.details');