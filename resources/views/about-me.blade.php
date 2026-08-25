<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi sono</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/style.css">
  </head>
  <body>

  <!-- navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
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
            Catalogo
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('product.list')}}">Tutti i miei prodotti</a></li>
          </ul>
    </div>
  </div>
</nav>


<header>
    <div class="container-fluid header">
        <div class="row h-100 justify-content-around align-items-center">
              <div class="col-6">
                <h2 class="text-white text-color text-center"> Chi sono</h2>
                <p class="text-white text-color">Lorem ipsum dolor sit amet consectetur adipisicing elit. Nesciunt molestiae placeat cupiditate dolorem, esse harum blanditiis, optio soluta asperiores quos aut accusantium eius assumenda ad. Natus sapiente ullam sunt incidunt.</p>
            </div>
            <div class="col-6">
                <img src="/media/logo.jpg" alt="foto" class="shadow rounded">
            </div>
        </div>
    </div>
</header>
  
<section>
  <div class="container userHeight">
    <div class="row h-100 justify-content-around align-items-center">
      @foreach ($users as $user)
      <div class="col-12 col-md-4">
        <div class="card" style="width: 18rem;">
  <div class="card-body">
    <h5 class="card-title">{{ $user['name'] }} {{$user['surname']}}</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">{{ $user['role'] }}</h6>
    <a href="{{ route('aboutMeDetails', ['name'=>$user['name']] )}}" class="card-link">Leggi di più</a>
  </div>
</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>