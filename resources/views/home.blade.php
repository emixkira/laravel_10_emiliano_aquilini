<x-layout title="Urban Journal">

    <header class="hero">

        <div class="container">

            <div class="hero-content">

                <p class="eyebrow">
                    Luoghi · Esperienze · Opinioni
                </p>

                <h1>
                    Le città raccontate da chi le vive.
                </h1>

                <p class="hero-description">
                    Recensioni indipendenti su ristoranti,
                    locali, musei, parchi e luoghi
                    che meritano di essere scoperti.
                </p>

                <div class="d-flex gap-3 flex-wrap mt-4">

                    <a
                        class="btn btn-journal btn-lg"
                        href="{{ route('reviews.index') }}"
                    >
                        Esplora le recensioni
                    </a>

                    @guest

                        <a
                            class="btn btn-outline-journal btn-lg"
                            href="{{ route('register') }}"
                        >
                            Unisciti alla community
                        </a>

                    @endguest

                    @auth

                        <a
                            class="btn btn-outline-journal btn-lg"
                            href="{{ route('reviews.create') }}"
                        >
                            Scrivi una recensione
                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </header>

    <main>

        <section class="section-padding">

            <div class="container">

                <div class="section-heading">

                    <p class="eyebrow">
                        Scopri
                    </p>

                    <h2>
                        Esperienze vere, raccontate dalle persone.
                    </h2>

                    <p>
                        Urban Journal raccoglie opinioni
                        e suggerimenti sui luoghi della città.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">

                        <article class="topic-card">

                            <span class="topic-number">
                                01
                            </span>

                            <h3>Food</h3>

                            <p>
                                Ristoranti, bar e locali da scoprire.
                            </p>

                        </article>

                    </div>

                    <div class="col-md-4">

                        <article class="topic-card">

                            <span class="topic-number">
                                02
                            </span>

                            <h3>Cultura</h3>

                            <p>
                                Musei, mostre, monumenti e teatri.
                            </p>

                        </article>

                    </div>

                    <div class="col-md-4">

                        <article class="topic-card">

                            <span class="topic-number">
                                03
                            </span>

                            <h3>Outdoor</h3>

                            <p>
                                Parchi, quartieri e luoghi da vivere.
                            </p>

                        </article>

                    </div>

                </div>

            </div>

        </section>

    </main>

</x-layout>