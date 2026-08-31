<x-layout>
    <div class="container-fluid products">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 text-white text-color text-center">
                <h2>{{ $product->title }}</h2>
                <h3>Categoria {{ $product->categories }}</h3>
                <h4> {{ $product->price }}
                <p> {{ $product->description }}</p>
            </div>
            <div class="col-12 col-md-6">
                <img src="{{ Storage::url($product->img) }}" alt="{{ $product->title}}">
            </div>
            <div class="row">
                <form action="{{ route('product.delete', compact('product'))}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Elimina il prodotto</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>