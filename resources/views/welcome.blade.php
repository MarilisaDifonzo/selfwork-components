<x-layout>

<header>
    <div class="container-fluid header">
        @if (session()->has('emailSent'))
        <div class="alert alert-success">
            {{ session('emailSent')}}
        </div>
        @endif
        @if (session()->has('emailError'))
        <div class="alert alert-danger">
            {{ session('emailError')}}
        </div>
        @endif
        @if (session()->has('successMessage'))
        <div class="alert alert-success">
            {{ session('successMessage')}}
        </div>
        @endif
        @if (session()->has('successMessage'))
        <div class="alert alert-danger">
             {{ session('errorMessage') }}
        </div>
        @endif
        <div class="row h-100">
           <div class="col-12 d-flex justify-content-center align-items-center">
                <h1 class=" display-1 fw-bold text-color"> Meraviglie fatte a mano</h1>
            </div>
        </div>
    </div>
</header>

</x-layout>