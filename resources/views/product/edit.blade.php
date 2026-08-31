<x-layout>
    <div class="container-fluid products">
        <div class="row justify-content-center">
            @if ($errors->any())
    <div class="alert alert-danger col-6 text-center">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="col-12 col-md-8 text-white text-color">
    <h2 class="display-4 text-center">Inserisci il tuo prodotto preferito</h2>
</div>
     <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
  <div class="mb-3">
    <label for="title" class="form-label">Prodotto:</label>
    <input type="text" name="title" class="form-control" id="title" aria-describedby="titleHelp" value="{{$product->title}}">
  </div>
  <div class="mb-3">
    <label for="categories" class="form-label">Categorie:</label>
    <input type="text" name="categories" class="form-control" id="categories" aria-describedby="categoriesHelp" value="{{$product->categories}}">
  </div>
  <div class="mb-3">
    <label for="price" class="form-label">Prezzo:</label>
    <input type="text" name="price" class="form-control" id="price" value="{{$product->price}}">
</div>

<div class="mb-3">
    <label for="description" class="form-label">Descrizione:</label>
    <textarea name="description" class="form-control" id="description"> {{$product->description}}</textarea>
</div>
    <div class="mb-3">
    <label for="img" class="form-label">Inserisci la foto</label>
    <input type="file" name="img" class="form-control" id="img" aria-describedby="categoriesHelp" value="{{old('')}}">
  </div>


  <button type="submit" class="btn btn-primary">Inserisci il tuo prodotto</button>
</form>
            </div>
        </div>
    </div>
</x-layout>