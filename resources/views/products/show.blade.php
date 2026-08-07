@extends('layouts.app')

@section(
    'title',
    ($product->seo_title ?: $product->name) . ' - ElectroShop'
)

@section(
    'meta_description',
    $product->meta_description
        ?: $product->short_description
)

@section(
    'meta_keywords',
    $product->meta_keywords
)

@section('content')

<div class="product-details-container">

    <div class="pd-container">

        {{-- Product Gallery --}}
        <div class="pd-gallery">

            <div class="pd-main-image">

                @if(
                    $product->image &&
                    file_exists(public_path($product->image))
                )
                    <img
                        id="pdBigImage"
                        src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                    >

                    <div id="pdZoomResult"></div>
                @else
                    <div class="image-placeholder">
                        <i class="fa-regular fa-image"></i>
                        <span>No product image</span>
                    </div>
                @endif

            </div>

            @php
                $productImages = collect([$product->image])
                    ->merge($product->gallery_images ?? [])
                    ->filter(function ($image) {
                        return $image &&
                            file_exists(public_path($image));
                    })
                    ->unique()
                    ->values();
            @endphp

            @if($productImages->isNotEmpty())

                <div class="pd-thumbs">

                    @foreach($productImages as $image)

                        <button
                            type="button"
                            class="pd-thumb-button"
                            aria-label="View image {{ $loop->iteration }}"
                        >
                            <img
                                src="{{ asset($image) }}"
                                class="{{ $loop->first
                                    ? 'pd-active'
                                    : '' }}"
                                alt="{{ $product->name }}"
                            >
                        </button>

                    @endforeach

                </div>

            @endif

        </div>

        {{-- Product Information --}}
        <div class="pd-details">

            <span class="pd-category-label">
                {{ $product->category->name
                    ?? 'Uncategorized' }}
            </span>

            <h1>{{ $product->name }}</h1>

            <div class="pd-meta-list">

                <p>
                    <strong>Brand:</strong>
                    {{ $product->brand_name
                        ?: 'Not specified' }}
                </p>

                <p>
                    <strong>Model:</strong>
                    {{ $product->model_number
                        ?: 'Not specified' }}
                </p>

                <p>
                    <strong>SKU:</strong>
                    {{ $product->sku }}
                </p>

            </div>

            {{-- Price --}}
            <div class="pd-price-box">

                @if($product->sale_price)

                    <span class="pd-new-price">
                        ৳{{ number_format(
                            $product->sale_price,
                            2
                        ) }}
                    </span>

                    <span class="pd-old-price">
                        ৳{{ number_format(
                            $product->regular_price,
                            2
                        ) }}
                    </span>

                @else

                    <span class="pd-new-price">
                        ৳{{ number_format(
                            $product->regular_price,
                            2
                        ) }}
                    </span>

                @endif

            </div>

            {{-- Highlight --}}
            @if($product->product_highlight)

                <div class="pd-offer-banner">
                    {{ $product->product_highlight }}
                </div>

            @endif

            {{-- Stock --}}
            <div class="pd-stock-box">

                <strong>Availability:</strong>

                @if($product->stock_quantity > 0)

                    <span class="stock-available">
                        In Stock
                        ({{ $product->stock_quantity }})
                    </span>

                @else

                    <span class="stock-unavailable">
                        Out of Stock
                    </span>

                @endif

            </div>

            {{-- Color --}}
            @if($product->color)

                <div class="pd-color">

                    <h3>
                        Color: {{ $product->color }}
                    </h3>

                    @if(
                        $product->image &&
                        file_exists(
                            public_path($product->image)
                        )
                    )
                        <div class="pd-color-box">

                            <img
                                src="{{ asset(
                                    $product->image
                                ) }}"
                                alt="{{ $product->color }}"
                            >

                        </div>
                    @endif

                </div>

            @endif

            {{-- Short Description --}}
            @if($product->short_description)

                <div class="pd-short-description">
                    {{ $product->short_description }}
                </div>

            @endif

            {{-- Cart Messages --}}
            @if(session('cart_success'))
                <div class="cart-message cart-message-success">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('cart_success') }}
                </div>
            @endif

            @if(session('cart_error'))
                <div class="cart-message cart-message-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('cart_error') }}
                </div>
            @endif

            {{-- Buttons --}}
            <div class="pd-buttons">

                <form
                    action="{{ route('buy.now', $product->id) }}"
                    method="POST"
                    class="pd-buy-form"
                    >
                    @csrf

                    <input
                        type="hidden"
                        name="quantity"
                        value="1"
                    >

                    <button
                        type="submit"
                        class="pd-buy-btn"
                        {{ $product->stock_quantity <= 0
                            ? 'disabled'
                            : '' }}
                    >
                        Buy Now
                    </button>
                </form>

                <form
                    action="{{ route('cart.add', $product->id) }}"
                    method="POST"
                    class="pd-cart-form"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="quantity"
                        value="1"
                    >

                    <button
                        type="submit"
                        class="pd-cart-btn"
                        {{ $product->stock_quantity <= 0
                            ? 'disabled'
                            : '' }}
                    >
                        <i class="fa-solid fa-cart-shopping"></i>

                        {{ $product->stock_quantity > 0
                            ? 'Add to Cart'
                            : 'Out of Stock' }}
                    </button>
                </form>

            </div>

        </div>

    </div>

    {{-- Description --}}
    <section class="pd-description-section">

        <h2>Product Description</h2>

        <div class="pd-description-content">
            {!! $product->description
                ?: '<p>No description available.</p>' !!}
        </div>

    </section>

    {{-- Specifications --}}
    <section class="pd-specification-section">

        <h2>Specification</h2>

        @php
            $specifications = [
                'Title' => $product->name,
                'Brand' => $product->brand_name,
                'Model' => $product->model_number,
                'SKU' => $product->sku,
                'Warranty' => $product->warranty,
                'Return Policy' => $product->return_policy,
                'Color' => $product->color,
                'Material' => $product->material,
                'Weight' => $product->weight,
                'Dimensions' => $product->dimensions,
                'Country Of Origin' =>
                    $product->country_of_origin,
                'Operating System' =>
                    $product->operating_system,
                'Connectivity' =>
                    $product->connectivity,
                'Battery Capacity' =>
                    $product->battery_capacity,
                'Charging Time' =>
                    $product->charging_time,
                'Bluetooth Version' =>
                    $product->bluetooth_version,
                'Power Source' =>
                    $product->power_source,
            ];
        @endphp

        <div class="pd-specification-table">

            @foreach(
                array_filter($specifications)
                as $title => $value
            )

                <div class="pd-spec-row">

                    <div class="pd-spec-title">
                        {{ $title }}:
                    </div>

                    <div class="pd-spec-value">
                        {{ $value }}
                    </div>

                </div>

            @endforeach

            @if($product->additional_specifications)

                <div class="pd-spec-row">

                    <div class="pd-spec-title">
                        Additional:
                    </div>

                    <div class="pd-spec-value">
                        {!! nl2br(
                            e(
                                $product
                                    ->additional_specifications
                            )
                        ) !!}
                    </div>

                </div>

            @endif

        </div>

    </section>

    {{-- Product Reviews --}}
    <section class="pd-review-section" id="product-reviews">
        @php
            $displayAverage = (float) ($averageRating ?? 0);
            $displayCount = (int) ($reviewCount ?? 0);
        @endphp

        <div class="pd-review-summary">
            <div class="pd-review-score">
                <strong>{{ number_format($displayAverage, 1) }}</strong>

                <div class="pd-average-stars" aria-label="{{ $displayAverage }} out of 5 stars">
                    @for($star = 1; $star <= 5; $star++)
                        @if($displayAverage >= $star)
                            <i class="fa-solid fa-star"></i>
                        @elseif($displayAverage >= ($star - 0.5))
                            <i class="fa-solid fa-star-half-stroke"></i>
                        @else
                            <i class="fa-regular fa-star"></i>
                        @endif
                    @endfor
                </div>

                <span>
                    Based on {{ $displayCount }}
                    {{ Str::plural('review', $displayCount) }}
                </span>
            </div>

            <div>
                <h2>Customer Reviews</h2>
                <p>Share your experience with this product.</p>
            </div>
        </div>

        @if(session('review_success'))
            <div class="review-alert review-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('review_success') }}</span>
            </div>
        @endif

        @if(session('review_error'))
            <div class="review-alert review-alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <span>{{ session('review_error') }}</span>
            </div>
        @endif

        <div class="pd-review-grid">
            <div class="pd-review-form-card">
                <h3>Write a Review</h3>

                <form action="{{ route('reviews.store', $product->id) }}" method="POST" id="productReviewForm">
                    @csrf

                    <div class="review-form-group">
                        <label>Your Rating <span>*</span></label>

                        <div class="review-star-input" id="reviewStarInput" data-selected="{{ old('rating', 0) }}">
                            @for($star = 1; $star <= 5; $star++)
                                <button type="button" class="review-star-button" data-rating="{{ $star }}" aria-label="{{ $star }} star">
                                    <i class="fa-solid fa-star"></i>
                                </button>
                            @endfor
                        </div>

                        <input type="hidden" name="rating" id="reviewRating" value="{{ old('rating') }}">
                        <small id="selectedRatingText">Select a rating</small>

                        @error('rating')
                            <span class="review-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="review-form-row">
                        <div class="review-form-group">
                            <label for="customer_name">Your Name <span>*</span></label>
                            <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" maxlength="100" required>
                            @error('customer_name')
                                <span class="review-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="review-form-group">
                            <label for="customer_email">Email Address <span>*</span></label>
                            <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email') }}" maxlength="150" required>
                            @error('customer_email')
                                <span class="review-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="review-form-group">
                        <label for="comment">Your Review <span>*</span></label>
                        <textarea name="comment" id="comment" rows="5" minlength="5" maxlength="1000" required>{{ old('comment') }}</textarea>
                        @error('comment')
                            <span class="review-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="review-submit-button">
                        <i class="fa-regular fa-paper-plane"></i>
                        Submit Review
                    </button>
                </form>
            </div>

            <div class="pd-review-list-card">
                <div class="pd-review-list-heading">
                    <h3>Reviews <span>({{ $displayCount }})</span></h3>
                </div>

                <div class="pd-review-list">
                    @forelse($product->approvedReviews as $review)
                        <article class="pd-review-item">
                            <div class="pd-review-item-header">
                                <div class="pd-review-user">
                                    <div class="pd-review-avatar">
                                        {{ Str::upper(Str::substr($review->customer_name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <h4>{{ $review->customer_name }}</h4>
                                        <time datetime="{{ $review->created_at->toDateString() }}">
                                            {{ $review->created_at->format('d M Y') }}
                                        </time>
                                    </div>
                                </div>

                                <div class="pd-review-stars" aria-label="{{ $review->rating }} out of 5 stars">
                                    @for($star = 1; $star <= 5; $star++)
                                        <i class="{{ $star <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                    @endfor
                                </div>
                            </div>

                            <p>{{ $review->comment }}</p>
                        </article>
                    @empty
                        <div class="pd-no-review">
                            <i class="fa-regular fa-comment-dots"></i>
                            <h4>No reviews yet</h4>
                            <p>Be the first customer to review this product.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())

        <section class="products related-products-section">

            <div class="title-row">

                <div>
                    <h2>Related Products</h2>
                    <p>
                        More products from this category
                    </p>
                </div>

                <a
                    href="{{ route('products.index') }}"
                    class="view-all"
                >
                    View All
                </a>

            </div>

            <div class="product-grid">

                @foreach(
                    $relatedProducts
                    as $relatedProduct
                )

                    <article class="product-card">

                        <a
                            href="{{ route(
                                'products.show',
                                $relatedProduct->slug
                            ) }}"
                            class="product-img"
                        >
                            @if(
                                $relatedProduct->image &&
                                file_exists(
                                    public_path(
                                        $relatedProduct->image
                                    )
                                )
                            )
                                <img
                                    src="{{ asset(
                                        $relatedProduct->image
                                    ) }}"
                                    alt="{{ $relatedProduct->name }}"
                                >
                            @else
                                <div class="image-placeholder">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            @endif
                        </a>

                        <span class="product-category-name">
                            {{ $relatedProduct
                                    ->category
                                    ->name
                                ?? 'Uncategorized' }}
                        </span>

                        <h3>
                            <a
                                href="{{ route(
                                    'products.show',
                                    $relatedProduct->slug
                                ) }}"
                            >
                                {{ Str::limit(
                                    $relatedProduct->name,
                                    48
                                ) }}
                            </a>
                        </h3>

                        <div class="price">

                            <span>
                                ৳{{ number_format(
                                    $relatedProduct->sale_price
                                        ?: $relatedProduct
                                            ->regular_price,
                                    2
                                ) }}
                            </span>

                        </div>

                        <a
                            href="{{ route(
                                'products.show',
                                $relatedProduct->slug
                            ) }}"
                            class="view-btn"
                        >
                            <i class="fa-solid fa-eye"></i>
                            View Product
                        </a>

                    </article>

                @endforeach

            </div>

        </section>

    @endif

</div>

@endsection

@push('scripts')

<script src="{{ asset(
    'frontend/js/product-details.js'
) }}"></script>

@endpush