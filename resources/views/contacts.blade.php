<x-layout>

    <header>

        <div class="container-fluid products">

            <div class="row h-100 justify-content-around align-items-center">

                <div class="col-12 h-25 d-flex justify-content-center align-items-center">

                    <h2 class="text-white text-color display-5 text-center">
                        Contattami
                    </h2>

                </div>


                <div class="col-12 col-md-3 text-center box d-flex flex-column justify-content-center align-items-center text-white">

                    <i class="icon bi bi-whatsapp"></i>

                    <p>
                        Scrivici su Whatsapp
                    </p>

                </div>


                <div class="col-12 col-md-3 text-center box d-flex flex-column justify-content-center align-items-center text-white">

                    <i class="icon bi bi-facebook"></i>

                    <p>
                        Seguici su Facebook
                    </p>

                </div>


                <div class="col-12 col-md-3 text-center box d-flex flex-column justify-content-center align-items-center text-white">

                    <i class="icon bi bi-instagram"></i>

                    <p>
                        Seguici su Instagram
                    </p>

                </div>

            </div>


            <div class="row justify-content-center align-items-center mt-5">

                <div class="col-12 col-md-8 text-white text-color">

                    <x-alert />


                    <h2 class="display-4 text-center">
                        O scrivimi una mail
                    </h2>


                    <form
                        method="POST"
                        action="{{ route('contactMe') }}"
                    >

                        @csrf


                        <div class="mb-3">

                            <label
                                for="user"
                                class="form-label"
                            >
                                Inserisci il tuo nome:
                            </label>


                            <input
                                type="text"
                                name="user"
                                id="user"
                                class="form-control @error('user') is-invalid @enderror"
                                value="{{ old('user') }}"
                            >


                            @error('user')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label"
                            >
                                Inserisci la tua mail:
                            </label>


                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                            >


                            @error('email')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="mb-3">

                            <label
                                for="message"
                                class="form-label"
                            >
                                Scrivi qui il tuo messaggio:
                            </label>


                            <textarea
                                name="message"
                                id="message"
                                rows="8"
                                class="form-control @error('message') is-invalid @enderror"
                            >{{ old('message') }}</textarea>


                            @error('message')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <div class="text-center">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Invia messaggio
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </header>

</x-layout>