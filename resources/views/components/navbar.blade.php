<nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{route('homepage')}}"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route('homepage')}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{route('aboutMe')}}">Chi sono </a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="{{route('contacts')}}">Contatti </a>
        </li>
            <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           I miei servizi
          </a>

          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('product.list')}}">Tutti i miei prodotti</a></li>
            <li><a class="dropdown-item" href="{{route('product.create')}}">Inserisci il tuo prodotto</a></li>
          </ul>
</li>
    </div>
  </div>
</nav>