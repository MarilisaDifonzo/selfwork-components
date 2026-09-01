<x-layout>
    <div class="container-fluid products">
        <div class="container">
            <div class="row g-4">

                @forelse ($products as $product)

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <x-card :product="$product" />
                    </div>

                @empty

                    <div class="col-12 d-flex justify-content-center">
                        <h2 class="text-white text-center text-color">
                            Nessun prodotto in piattaforma
                        </h2>
                    </div>

                @endforelse

            </div>
        </div>
    </div>
</x-layout>