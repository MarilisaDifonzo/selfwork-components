<x-layout>
    <div class="container-fluid products">
        <div class="row justify-content-center">

            <h2 class="text-white text-color text-center">
                Profilo di {{ Auth::user()->name }}
            </h2>

            @forelse (Auth::user()->products as $product)

                <div class="col-12 col-md-4 mb-3 d-flex justify-content-center">
                    <x-card :product="$product" />
                </div>

            @empty
             <div class="col-12 text-center">
                <h3 class="text-white text-center text-color">Non hai ancora pubblicato nessun prodotto</h3>
                 <a href="{{ route('product.create') }}" class="btn bnt-outline-warning">Pubblica il tuo primo prodotto</a>
             </div>
            @endforelse

        </div>
    </div>
</x-layout>
