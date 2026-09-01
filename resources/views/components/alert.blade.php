@if (session('emailSent'))

    <div class="alert alert-success">
        {{ session('emailSent') }}
    </div>

@endif


@if (session('emailError'))

    <div class="alert alert-danger">
        {{ session('emailError') }}
    </div>

@endif


@if (session('successMessage'))

    <div class="alert alert-success">
        {{ session('successMessage') }}
    </div>

@endif


@if (session('errorMessage'))

    <div class="alert alert-danger">
        {{ session('errorMessage') }}
    </div>

@endif