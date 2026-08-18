@props([
    'review'
])

<article class="review-card">

    @if ($review->image)

        <img
            src="{{ $review->image }}"
            alt="{{ $review->title }}"
            class="review-image"
        >

    @else

        <div class="review-placeholder">
            URBAN
        </div>

    @endif

    <div class="review-card-body">

        <span class="review-category">
            {{ $review->category }}
        </span>

        <h2>
            {{ $review->title }}
        </h2>

        <p class="review-place">
            {{ $review->place }}
        </p>

        <p class="review-rating">
            {{ $review->rating }} / 5
        </p>

        <p class="review-description">
            {{ $review->description }}
        </p>

        <div class="review-author">

            Pubblicato da

            <strong>
                {{ $review->user->name }}
            </strong>

        </div>

    </div>

</article>