<x-layout title="Login - Urban Journal">

    <main class="auth-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-5">

                    <div class="auth-box">

                        <p class="eyebrow">
                            Bentornato
                        </p>

                        <h1>
                            Accedi
                        </h1>

                        <p class="auth-description">
                            Accedi al tuo account per pubblicare recensioni.
                        </p>

                        @error('email')

                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>

                        @enderror

                        <form
                            method="POST"
                            action="{{ route('login') }}"
                        >

                            @csrf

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
                                    class="form-control"
                                >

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
                                    class="form-control"
                                >

                            </div>

                            <button
                                type="submit"
                                class="btn btn-journal btn-lg w-100"
                            >
                                Accedi
                            </button>

                        </form>

                        <p class="auth-link mt-4">

                            Non hai ancora un account?

                            <a href="{{ route('register') }}">
                                Registrati
                            </a>

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </main>

</x-layout>