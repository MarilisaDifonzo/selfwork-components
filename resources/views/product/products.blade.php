<x-layout>

<header>
    <div class="container-fluid products">
        <div class="row h-100 justify-content-center">
            <div class="row">
                <h2 class="display-5 text-white text-center text-color"> Tutti i prodotti</h2>
            </div>
          @foreach ($products as $product)
          <div class="col-12 col-md-3">
           <x-card 
           :product="$product"

           title="{{$product['title']}}"
           />
          </div>
          @endforeach
        </div>
    </div>
</header>

</x-layout>