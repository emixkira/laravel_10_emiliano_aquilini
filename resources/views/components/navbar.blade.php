<nav class="navbar navbar-expand-lg site-navbar">

    <div class="container">

        <a
            class="site-logo"
            href="{{ route('home') }}"
        >
            Urban<span>Journal</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Apri menu"
        >

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="mainNavbar"
        >

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('home') }}"
                    >
                        Home
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('reviews.index') }}"
                    >
                        Recensioni
                    </a>

                </li>

                @guest

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="{{ route('login') }}"
                        >
                            Login
                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="btn btn-journal"
                            href="{{ route('register') }}"
                        >
                            Registrati
                        </a>

                    </li>

                @endguest

                @auth

                    <li class="nav-item">

                        <a
                            class="btn btn-journal"
                            href="{{ route('reviews.create') }}"
                        >
                            Scrivi recensione
                        </a>

                    </li>

                    <li class="nav-item">

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-link nav-link"
                            >
                                Logout
                            </button>

                        </form>

                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>