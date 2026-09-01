<x-layout>

    <header>

        <div class="container-fluid products">

            <div class="row justify-content-center">

                <div class="col-12">

                    <h2 class="display-5 text-white text-center text-color mb-5">
                        Tutti i prodotti
                    </h2>

                </div>


                @foreach ($products as $product)

                    <div class="col-12 col-md-3">

                        <x-card :product="$product" />

                    </div>

                @endforeach

            </div>

        </div>

    </header>

</x-layout>