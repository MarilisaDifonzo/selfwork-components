<x-layout>

    <header>

        <div class="container-fluid products">

            <div class="row h-100 justify-content-center align-items-center">


                <div class="col-12">

                    <h2 class="display-5 text-white text-center text-color">

                        Dettagli del prodotto:
                        {{ $product->title }}

                    </h2>

                </div>


                <div class="col-12 col-md-6 text-white d-flex flex-column justify-content-center align-items-center">

                    <h2>
                        Prodotto: {{ $product->title }}
                    </h2>

                    <h4>
                        Categoria: {{ $product->categories }}
                    </h4>

                    <h3>
                        Prezzo: {{ $product->price }}
                    </h3>

                    <p>
                        Informazioni utili:
                        {{ $product->description }}
                    </p>

                </div>


                <div class="col-12 col-md-6 d-flex justify-content-center detailsImg">

                    @if ($product->img)

                        <img
                            src="{{ Storage::url($product->img) }}"
                            alt="Foto di {{ $product->title }}"
                            class="img-fluid"
                        >

                    @else

                        <img
                            src="https://picsum.photos/600/400"
                            alt="{{ $product->title }}"
                            class="img-fluid"
                        >

                    @endif

                </div>

            </div>

        </div>

    </header>

</x-layout>