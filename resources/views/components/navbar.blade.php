<nav class="navbar navbar-expand-lg">

    <div class="container-fluid">

        <a
            class="navbar-brand"
            href="{{ route('homepage') }}"
        >
            Meraviglie fatte a mano
        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse"
            id="navbarSupportedContent"
        >

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('homepage') }}"
                    >
                        Home
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('aboutMe') }}"
                    >
                        Chi sono
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('contacts') }}"
                    >
                        Contatti
                    </a>

                </li>


                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        I miei servizi
                    </a>


                    <ul class="dropdown-menu">

                        <li>

                            <a
                                class="dropdown-item"
                                href="{{ route('product.index') }}"
                            >
                                Tutti i miei prodotti
                            </a>

                        </li>


                        @auth

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('product.create') }}"
                                >
                                    Inserisci il tuo prodotto
                                </a>

                            </li>

                        @endauth

                    </ul>

                </li>


                <li class="nav-item dropdown">

                    @auth

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Ciao, {{ Auth::user()->name }}
                        </a>


                        <ul class="dropdown-menu">

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('user.profile') }}"
                                >
                                    Profilo personale
                                </a>

                            </li>


                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('form-logout').submit();"
                                >
                                    Logout
                                </a>


                                <form
                                    id="form-logout"
                                    action="{{ route('logout') }}"
                                    method="POST"
                                    class="d-none"
                                >
                                    @csrf
                                </form>

                            </li>

                        </ul>

                    @else

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Ciao, Ospite!
                        </a>


                        <ul class="dropdown-menu">

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('login') }}"
                                >
                                    Login
                                </a>

                            </li>


                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('register') }}"
                                >
                                    Registrati
                                </a>

                            </li>

                        </ul>

                    @endauth

                </li>

            </ul>

        </div>

    </div>

</nav>