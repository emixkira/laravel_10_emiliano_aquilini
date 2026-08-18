<x-layout title="Nuova recensione - Urban Journal">

    <main class="section-padding">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-8">

                    <div class="form-box">

                        <p class="eyebrow">
                            Nuova recensione
                        </p>

                        <h1>
                            Racconta la tua esperienza
                        </h1>

                        <form
                            method="POST"
                            action="{{ route('reviews.store') }}"
                        >

                            @csrf

                            <div class="mb-4">

                                <label class="form-label">
                                    Titolo
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    class="form-control @error('title') is-invalid @enderror"
                                >

                                @error('title')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Luogo
                                </label>

                                <input
                                    type="text"
                                    name="place"
                                    value="{{ old('place') }}"
                                    class="form-control @error('place') is-invalid @enderror"
                                >

                                @error('place')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Categoria
                                </label>

                                <select
                                    name="category"
                                    class="form-select @error('category') is-invalid @enderror"
                                >

                                    <option value="">
                                        Seleziona
                                    </option>

                                    <option value="Food">
                                        Food
                                    </option>

                                    <option value="Cultura">
                                        Cultura
                                    </option>

                                    <option value="Natura">
                                        Natura
                                    </option>

                                    <option value="Altro">
                                        Altro
                                    </option>

                                </select>

                                @error('category')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Voto
                                </label>

                                <select
                                    name="rating"
                                    class="form-select @error('rating') is-invalid @enderror"
                                >

                                    <option value="">
                                        Seleziona
                                    </option>

                                    <option value="1">1 / 5</option>
                                    <option value="2">2 / 5</option>
                                    <option value="3">3 / 5</option>
                                    <option value="4">4 / 5</option>
                                    <option value="5">5 / 5</option>

                                </select>

                                @error('rating')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    URL immagine
                                </label>

                                <input
                                    type="url"
                                    name="image"
                                    value="{{ old('image') }}"
                                    class="form-control @error('image') is-invalid @enderror"
                                    placeholder="https://..."
                                >

                                @error('image')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Recensione
                                </label>

                                <textarea
                                    name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                >{{ old('description') }}</textarea>

                                @error('description')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            <button
                                class="btn btn-journal btn-lg"
                                type="submit"
                            >
                                Pubblica recensione
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </main>

</x-layout>