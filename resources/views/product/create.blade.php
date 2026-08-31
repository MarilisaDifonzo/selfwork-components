<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Inserisci il tuo prodotto preferito</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
               
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <form method="post" action="{{route('product.submit')}}" enctype="multipart/form-data">
                    @csrf
  <div class="mb-3">
    <label for="title" class="form-label">Prodotto:</label>
    <input type="text" name="title" class="form-control" id="title" aria-describedby="titleHelp" value="{{old('title')}}">
  </div>
  <div class="mb-3">
    <label for="categories" class="form-label">Categorie:</label>
    <input type="text" name="categories" class="form-control" id="categories" aria-describedby="categoriesHelp" value="{{old('categories')}}">
  </div>
  <div class="mb-3">
    <label for="price" class="form-label">Prezzo:</label>
    <input type="text" name="price" class="form-control" id="price">
</div>

<div class="mb-3">
    <label for="description" class="form-label">Descrizione:</label>
    <textarea name="description" class="form-control" id="description"></textarea>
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