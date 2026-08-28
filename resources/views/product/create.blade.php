<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Inserisci il tuo prodotto preferito</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <form method="post" action="{{route('product.submit')}}">
                    @csrf
  <div class="mb-3">
    <label for="title" class="form-label">Prodotto:</label>
    <input type="text" name="title" class="form-control" id="title" aria-describedby="titleHelp">
  </div>
  <div class="mb-3">
    <label for="categories" class="form-label">Categorie:</label>
    <input type="text" name="categories" class="form-control" id="categories" aria-describedby="categoriesHelp">
  </div>


  <button type="submit" class="btn btn-primary">Inserisci il tuo prodotto</button>
</form>
            </div>
        </div>
    </div>
</x-layout>