<x-layout title="Registrazione - Urban Journal">

    <main class="auth-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-5">

                    <div class="auth-box">

                        <p class="eyebrow">
                            Community
                        </p>

                        <h1>
                            Registrati
                        </h1>

                        <p class="auth-description">
                            Crea il tuo account e condividi
                            le tue esperienze.
                        </p>

                        <form
                            method="POST"
                            action="{{ route('register') }}"
                        >

                            @csrf

                            <div class="mb-4">

                                <label
                                    for="name"
                                    class="form-label"
                                >
                                    Nome
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                >

                                @error('name')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label
                                    for="email"
                                    class="form-label"
                                >
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                >

                                @error('email')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label
                                    for="password"
                                    class="form-label"
                                >
                                    Password
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                >

                                @error('password')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label
                                    for="password_confirmation"
                                    class="form-label"
                                >
                                    Conferma password
                                </label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                >

                            </div>

                            <button
                                type="submit"
                                class="btn btn-journal btn-lg w-100"
                            >
                                Crea account
                            </button>

                        </form>

                        <p class="auth-link mt-4">

                            Hai già un account?

                            <a href="{{ route('login') }}">
                                Accedi
                            </a>

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </main>

</x-layout>