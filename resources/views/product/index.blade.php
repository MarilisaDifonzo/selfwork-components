<x-layout>
    <div class="container-fluid products">
        <div class="row">
            @forelse ($products as $product)
            <div class="col-12 col-md-4">
                <x-card :product="$product" />
                @empty
                <div class="col-12 d-flex justify-content-center">
                    <h2 class="text-white text-center text-color">Nessun prodotto in piattaforma</h2>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>