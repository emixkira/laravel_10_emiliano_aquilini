<x-layout title="Recensioni - Urban Journal">

    <header class="internal-hero">

        <div class="container">

            <p class="eyebrow">
                Community
            </p>

            <h1>
                Le esperienze della città.
            </h1>

            <p>
                Recensioni pubblicate dagli utenti
                della community Urban Journal.
            </p>

        </div>

    </header>

    <main class="section-padding">

        <div class="container">

            @if (session('success'))

                <div class="alert alert-success mb-5">
                    {{ session('success') }}
                </div>

            @endif

            @if ($reviews->count() > 0)

                <div class="row g-4">

                    @foreach ($reviews as $review)

                        <div class="col-12 col-md-6 col-lg-4">

                            <x-review-card :review="$review" />

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-box">

                    <p class="eyebrow">
                        Archivio vuoto
                    </p>

                    <h2>
                        Non ci sono ancora recensioni.
                    </h2>

                    <p>
                        Registrati e condividi la prima esperienza.
                    </p>

                    @guest

                        <a
                            class="btn btn-journal"
                            href="{{ route('register') }}"
                        >
                            Registrati
                        </a>

                    @endguest

                    @auth

                        <a
                            class="btn btn-journal"
                            href="{{ route('reviews.create') }}"
                        >
                            Scrivi recensione
                        </a>

                    @endauth

                </div>

            @endif

        </div>

    </main>

</x-layout>