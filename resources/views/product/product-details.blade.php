<x-layout>

<header>
    <div class="container-fluid products">
        <div class="row h-100 justify-content-center">
            <div class="row">
                <h2 class="display-5 text-white text-center text-color"> Dettagli del prodotto: {{$product['title']}}</h2>
            </div>
          <div class="col-12 col-md-6 text-white d-flex flex-column justify-content-center align-items-center">
            <h2>Prodotto: {{ $product['title'] }}</h2>
            <h4> Categoria: {{ $product['categories'] }}</h4>
            <h3> Prezzo: {{ $product['price']}}</h3>
            <h2> Informazioni utili: {{ $product['description']}}</h2>
         
          </div>
          <div class="col-12 col-md-6 d-flex justify-content-center detailsImg">
            <img src="{{$product['img']}}" alt="foto di {{$product['title']}}">
          </div>
        </div>
    </div>
</header>

</x-layout>