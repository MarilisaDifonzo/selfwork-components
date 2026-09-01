<x-layout>

    <header>

        <div class="container-fluid header">

            <div class="row h-100 justify-content-around align-items-center">

                <div class="col-12 col-md-6">

                    <h2 class="text-white text-color text-center">
                        Chi sono
                    </h2>

                    <p class="text-white">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        Nesciunt molestiae placeat cupiditate dolorem, esse harum
                        blanditiis, optio soluta asperiores quos aut accusantium
                        eius assumenda ad. Natus sapiente ullam sunt incidunt.
                    </p>

                </div>


                <div class="col-12 col-md-6 text-center">

                    <img
                        src="/media/logo.jpg"
                        alt="Meraviglie fatte a mano"
                        class="shadow rounded img-fluid"
                    >

                </div>

            </div>

        </div>

    </header>


    <section>

        <div class="container userHeight">

            <div class="row h-100 justify-content-around align-items-center">

                @foreach ($users as $user)

                    <div class="col-12 col-md-4 mb-4">

                        <div
                            class="card mx-auto"
                            style="width: 18rem;"
                        >

                            <div class="card-body">

                                <h5 class="card-title">
                                    {{ $user['name'] }}
                                    {{ $user['surname'] }}
                                </h5>

                                <h6 class="card-subtitle mb-2 text-body-secondary">
                                    {{ $user['role'] }}
                                </h6>

                                <a
                                    href="{{ route('aboutMeDetails', ['name' => $user['name']]) }}"
                                    class="card-link"
                                >
                                    Leggi di più
                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

</x-layout>