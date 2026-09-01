<div class="card product-card">

    @if (!$product->img)

        <img
            src="https://picsum.photos/600/400"
            class="card-img-top cardImg"
            alt="{{ $product->title }}"
        >

    @else

        <img
            src="{{ Storage::url($product->img) }}"
            class="card-img-top cardImg"
            alt="{{ $product->title }}"
        >

    @endif


    <div class="card-body">

        <h3 class="card-title">
            {{ $product->title }}
        </h3>


        <h5 class="card-category">
            {{ $product->categories }}
        </h5>


        <h6 class="card-price">
            {{ $product->price }}
        </h6>


        <p class="card-text">
            {{ $product->description }}
        </p>


        <p class="card-author">
            Creato da:
            {{ $product->user?->name ?? 'Utente sconosciuto' }}
        </p>


        <div class="card-buttons">

            <a
                href="{{ route('product.show', $product) }}"
                class="btn btn-primary"
            >
                Leggi di più
            </a>


            @auth

                @if ($product->user_id == Auth::id())

                    <a
                        href="{{ route('product.edit', $product) }}"
                        class="btn btn-primary"
                    >
                        Modifica il prodotto
                    </a>

                @endif

            @endauth

        </div>

    </div>

</div>