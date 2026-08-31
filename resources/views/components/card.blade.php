 <div class="card mb-3" style="width: 18rem;">
  @if (!$product->img)
  <img src="https://picsum.photos/200" class="card-img-top imgCard" alt="{{$product->title}}">
  @else
   <img src="{{ Storage::url($product->img) }}" class="card-img-top cardImg img-fluid" alt="{{ $product->title }}">
   @endif
  <div class="card-body">
    <h3 class="card-title">{{$product->title}}</h3>

    <h5 class="card-title muted">{{$product['categories']}}</h5>
    <h6 class="card-title muted">{{$product['price']}}</h6>
    <p class="card-text">{{$product['description']}}</p>
    <a href="{{ route('product.show', compact('product')) }}" class="btn btn-primary">Leggi di più</a>
   <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary">Modifica il prodotto</a>
  </div>
</div>
