<x-layout>

    <div class="container py-5">

        <h1 class="text-center mb-5">
            {{ $user['name'] }} {{ $user['surname'] }}
        </h1>


        <div class="card mx-auto" style="max-width: 500px;">

            <div class="card-body text-center">

                <h2>
                    {{ $user['name'] }}
                    {{ $user['surname'] }}
                </h2>

                <h5 class="text-body-secondary">
                    {{ $user['role'] }}
                </h5>

            </div>

        </div>

    </div>

</x-layout>