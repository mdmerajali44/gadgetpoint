@extends('layouts.app')

@section(
    'title',
    ($product->seo_title ?: $product->name) . ' - GadgetPoint'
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

    <button
        type="button"
        id="pdSpecToggle"
        class="pd-spec-toggle"
        aria-expanded="false"
        aria-controls="pdSpecContent"
    >
        <span>Specification</span>

        <i class="fa-solid fa-chevron-down"></i>
    </button>

    @php
        $standardGroups = [
            'Basic Information' => [
                'Title' => $product->name,
                'Brand' => $product->brand_name,
                'Model' => $product->model_number,
                'SKU' => $product->sku,
            ],
            'General Specifications' => [
                'Warranty' => $product->warranty,
                'Return Policy' => $product->return_policy,
                'Color' => $product->color,
                'Material' => $product->material,
                'Weight' => $product->weight,
                'Dimensions' => $product->dimensions,
                'Country Of Origin' => $product->country_of_origin,
                'Operating System' => $product->operating_system,
                'Connectivity' => $product->connectivity,
            ],
        ];

        $mobile = $product->mobile_specifications ?? [];
        $mobileGroups = [
            'General' => [
                'Device Type' => $mobile['device_type'] ?? null,
                'Release Date' => $mobile['release_date'] ?? null,
            ],
            'Hardware & Software' => [
                'OS Version' => $mobile['os_version'] ?? null,
                'User Interface' => $mobile['user_interface'] ?? null,
                'Chipset' => $mobile['chipset'] ?? null,
                'CPU' => $mobile['cpu'] ?? null,
                'CPU Cores' => $mobile['cpu_cores'] ?? null,
                'Architecture' => $mobile['architecture'] ?? null,
                'Fabrication' => $mobile['fabrication'] ?? null,
                'GPU' => $mobile['gpu'] ?? null,
            ],
            'Display' => [
                'Display Type' => $mobile['display_type'] ?? null,
                'Screen Size' => $mobile['screen_size'] ?? null,
                'Resolution' => $mobile['resolution'] ?? null,
                'Aspect Ratio' => $mobile['aspect_ratio'] ?? null,
                'Pixel Density' => $mobile['pixel_density'] ?? null,
                'Screen-to-Body Ratio' => $mobile['screen_to_body_ratio'] ?? null,
                'Screen Protection' => $mobile['screen_protection'] ?? null,
                'Bezel-less Display' => $mobile['bezel_less_display'] ?? null,
                'Touch Screen' => $mobile['touch_screen'] ?? null,
                'Refresh Rate' => $mobile['refresh_rate'] ?? null,
                'Notch' => $mobile['notch'] ?? null,
            ],
            'Primary Camera' => [
                'Camera Setup' => $mobile['rear_camera_setup'] ?? null,
                'Resolution' => $mobile['rear_camera'] ?? null,
                'Autofocus' => $mobile['rear_autofocus'] ?? null,
                'Flash' => $mobile['rear_flash'] ?? null,
                'Image Resolution' => $mobile['rear_image_resolution'] ?? null,
                'Settings' => $mobile['rear_camera_settings'] ?? null,
                'Zoom' => $mobile['rear_zoom'] ?? null,
                'Shooting Modes' => $mobile['rear_shooting_modes'] ?? null,
                'Aperture' => $mobile['rear_aperture'] ?? null,
                'Camera Features' => $mobile['rear_camera_features'] ?? null,
                'Video Recording' => $mobile['rear_video_recording'] ?? null,
                'Video FPS' => $mobile['rear_video_fps'] ?? null,
            ],
            'Selfie Camera' => [
                'Camera Setup' => $mobile['selfie_camera_setup'] ?? null,
                'Resolution' => $mobile['front_camera'] ?? null,
                'Video Recording' => $mobile['selfie_video_recording'] ?? null,
                'Video FPS' => $mobile['selfie_video_fps'] ?? null,
                'Aperture' => $mobile['selfie_aperture'] ?? null,
            ],
            'Design & Protection' => [
                'Height' => $mobile['height'] ?? null,
                'Width' => $mobile['width'] ?? null,
                'Thickness' => $mobile['thickness'] ?? null,
                'Waterproof' => $mobile['waterproof'] ?? null,
                'IP Rating' => $mobile['ip_rating'] ?? null,
                'Ruggedness' => $mobile['ruggedness'] ?? null,
            ],
            'Battery & Charging' => [
                'Battery Type' => $mobile['battery_type'] ?? null,
                'Battery Capacity' => $product->battery_capacity ?: ($mobile['battery_capacity'] ?? null),
                'Charging Time' => $product->charging_time,
                'Quick Charging' => $mobile['charging'] ?? null,
                'Power Source' => $product->power_source,
                'Placement' => $mobile['battery_placement'] ?? null,
                'USB Type-C' => $mobile['usb_type_c'] ?? null,
            ],
            'Memory & Storage' => [
                'Internal Storage' => $mobile['internal_storage'] ?? null,
                'Storage Type' => $mobile['storage_type'] ?? null,
                'USB OTG' => $mobile['usb_otg'] ?? null,
                'RAM' => $mobile['ram'] ?? null,
            ],
            'Network & Connectivity' => [
                'Network' => $mobile['network_support'] ?? null,
                'SIM Slot' => $mobile['sim_slot'] ?? null,
                'SIM Size' => $mobile['sim_size'] ?? null,
                'EDGE' => $mobile['edge'] ?? null,
                'GPRS' => $mobile['gprs'] ?? null,
                'VoLTE' => $mobile['volte'] ?? null,
                'Speed' => $mobile['network_speed'] ?? null,
                'WLAN' => $mobile['wlan'] ?? null,
                'Bluetooth Version' => $product->bluetooth_version ?: ($mobile['network_bluetooth'] ?? null),
                'GPS' => $mobile['gps'] ?? null,
                'Wi-Fi Hotspot' => $mobile['wifi_hotspot'] ?? null,
                'USB' => $mobile['usb'] ?? null,
            ],
            'Sensors & Security' => [
                'Light Sensor' => $mobile['light_sensor'] ?? null,
                'Fingerprint Sensor' => $mobile['fingerprint_available'] ?? null,
                'Finger Sensor Position' => $mobile['fingerprint_sensor'] ?? null,
                'Face Unlock' => $mobile['face_unlock'] ?? null,
                'Other Sensors' => $mobile['other_sensors'] ?? null,
            ],
            'Multimedia' => [
                'FM Radio' => $mobile['fm_radio'] ?? null,
                'Loudspeaker' => $mobile['loudspeaker'] ?? null,
                'Audio Jack' => $mobile['audio_jack'] ?? null,
                'Video' => $mobile['video'] ?? null,
                'Document Reader' => $mobile['document_reader'] ?? null,
            ],
            'More' => [
                'Features' => $mobile['features'] ?? null,
            ],
        ];
    @endphp

    <div
        class="pd-spec-content"
        id="pdSpecContent"
    >

        <div class="pd-specification-table">

            @foreach($standardGroups as $groupTitle => $groupSpecifications)
                @php
                    $visibleStandardSpecifications = array_filter($groupSpecifications);
                @endphp

                @if(!empty($visibleStandardSpecifications))
                    <div class="pd-mobile-spec-heading">
                        {{ $groupTitle }}
                    </div>

                    @foreach($visibleStandardSpecifications as $title => $value)
                        <div class="pd-spec-row">
                            <div class="pd-spec-title">
                                {{ $title }}:
                            </div>

                            <div class="pd-spec-value">
                                {{ $value }}
                            </div>
                        </div>
                    @endforeach
                @endif
            @endforeach

            @foreach($mobileGroups as $groupTitle => $groupSpecifications)
                @php
                    $visibleMobileSpecifications = array_filter($groupSpecifications);
                @endphp

                @if(!empty($visibleMobileSpecifications))
                    <div class="pd-mobile-spec-heading">
                        {{ $groupTitle }}
                    </div>

                    @foreach($visibleMobileSpecifications as $title => $value)
                        <div class="pd-spec-row">
                            <div class="pd-spec-title">
                                {{ $title }}:
                            </div>

                            <div class="pd-spec-value">
                                {{ $value }}
                            </div>
                        </div>
                    @endforeach
                @endif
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

    </div>

</section>

    {{-- Product Reviews --}}
    <section class="pd-review-section" id="product-reviews">
        @php
            $displayAverage = (float) ($averageRating ?? 0);
            $displayCount = (int) ($reviewCount ?? 0);
        @endphp

        <div
            class="pd-review-summary"
            id="reviewToggle"
            role="button"
            tabindex="0"
            aria-expanded="false"
            aria-controls="reviewCollapsibleContent"
            onclick="
                if (window.innerWidth <= 768) {
                    const content = document.getElementById('reviewCollapsibleContent');
                    const section = document.getElementById('product-reviews');
                    const isOpen = content.classList.toggle('review-content-open');

                    section.classList.toggle('review-accordion-open', isOpen);
                    this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                }
            "
            onkeydown="
                if (
                    window.innerWidth <= 768 &&
                    (event.key === 'Enter' || event.key === ' ')
                ) {
                    event.preventDefault();
                    this.click();
                }
            "
        >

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

            <div class="pd-review-summary-text">
                <h2>Customer Reviews</h2>
                <p>Share your experience with this product.</p>
            </div>

            <span class="pd-review-toggle-icon" aria-hidden="true">
                <i class="fa-solid fa-chevron-down"></i>
            </span>

        </div>

        <div
            id="reviewCollapsibleContent"
            class="pd-review-collapsible-content {{
                $errors->has('rating') ||
                $errors->has('customer_name') ||
                $errors->has('customer_email') ||
                $errors->has('comment') ||
                session('review_success') ||
                session('review_error')
                    ? 'review-content-open'
                    : ''
            }}"
        >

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

                    @guest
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
                    @endguest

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

        </div>{{-- End reviewCollapsibleContent --}}
    </section>

    {{-- =========================================================
     RELATED PRODUCTS
========================================================= --}}
@if($relatedProducts->isNotEmpty())

    <section class="products related-products-section">

        {{-- Related Products Heading --}}
        <div class="title-row related-products-heading">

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

        {{-- Related Products Grid --}}
        <div class="product-grid related-products-grid">

            @foreach($relatedProducts as $relatedProduct)

                @php
                    $hasRelatedDiscount =
                        $relatedProduct->sale_price &&
                        $relatedProduct->regular_price >
                        $relatedProduct->sale_price;

                    $relatedDiscountPercentage = $hasRelatedDiscount
                        ? round(
                            (
                                (
                                    $relatedProduct->regular_price -
                                    $relatedProduct->sale_price
                                ) /
                                $relatedProduct->regular_price
                            ) * 100
                        )
                        : null;

                    $relatedDisplayPrice =
                        $relatedProduct->sale_price
                        ?: $relatedProduct->regular_price;

                    $relatedAverageRating = round(
                        (float) (
                            $relatedProduct->average_rating ?? 0
                        ),
                        1
                    );

                    $relatedReviewCount = (int) (
                        $relatedProduct->review_count ?? 0
                    );
                @endphp

                <article class="product-card related-product-card">

                    {{-- Discount or Featured Badge --}}
                    @if($hasRelatedDiscount)

                        <span class="sale red">
                            -{{ $relatedDiscountPercentage }}%
                        </span>

                    @elseif($relatedProduct->is_featured)

                        <span class="sale blue">
                            Featured
                        </span>

                    @endif

                    {{-- Product Image --}}
                    <a
                        href="{{ route(
                            'products.show',
                            $relatedProduct->slug
                        ) }}"
                        class="product-img related-product-image"
                    >
                        @if(
                            $relatedProduct->image &&
                            file_exists(
                                public_path($relatedProduct->image)
                            )
                        )

                            <img
                                src="{{ asset($relatedProduct->image) }}"
                                alt="{{ $relatedProduct->name }}"
                            >

                        @else

                            <div class="image-placeholder">
                                <i class="fa-regular fa-image"></i>
                            </div>

                        @endif
                    </a>

                    {{-- Category Name --}}
                    <span class="product-category-name related-category-name">
                        {{ $relatedProduct->category->name
                            ?? 'Uncategorized' }}
                    </span>

                    {{-- Product Name --}}
                    <h3 class="related-product-name">
                        <a
                            href="{{ route(
                                'products.show',
                                $relatedProduct->slug
                            ) }}"
                        >
                            {{ Str::limit(
                                $relatedProduct->name,
                                30
                            ) }}
                        </a>
                    </h3>

                    {{-- Product Rating --}}
                    <div
                        class="related-product-rating"
                        aria-label="{{ $relatedAverageRating }} out of 5 stars"
                        title="{{ $relatedAverageRating }} out of 5 from {{ $relatedReviewCount }} reviews"
                    >
                        @for($star = 1; $star <= 5; $star++)

                            @if($relatedAverageRating >= $star)

                                <i class="fa-solid fa-star filled-star"></i>

                            @elseif(
                                $relatedAverageRating >= ($star - 0.5)
                            )

                                <i class="fa-solid fa-star-half-stroke filled-star"></i>

                            @else

                                <i class="fa-regular fa-star empty-star"></i>

                            @endif

                        @endfor

                        <span class="rating-count">
                            ({{ $relatedReviewCount }})
                        </span>
                    </div>

                    {{-- Product Price --}}
                    <div class="related-product-price">

                        <span class="related-current-price">
                            ৳{{ number_format(
                                $relatedDisplayPrice,
                                2
                            ) }}
                        </span>

                        @if($hasRelatedDiscount)

                            <del class="related-regular-price">
                                ৳{{ number_format(
                                    $relatedProduct->regular_price,
                                    2
                                ) }}
                            </del>

                        @endif

                    </div>

                    {{-- Product Buttons --}}
                    <div class="related-product-actions">

                        {{-- Details Button --}}
                        <a
                            href="{{ route(
                                'products.show',
                                $relatedProduct->slug
                            ) }}"
                            class="related-details-button"
                        >
                            <i class="fa-regular fa-eye"></i>
                            <span>Details</span>
                        </a>

                        {{-- Add To Cart --}}
                        <form
                            action="{{ route(
                                'cart.add',
                                $relatedProduct->id
                            ) }}"
                            method="POST"
                            class="related-cart-form"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="quantity"
                                value="1"
                            >

                            <button
                                type="submit"
                                class="related-cart-button"
                                data-product-id="{{ $relatedProduct->id }}"
                                {{ $relatedProduct->stock_quantity <= 0
                                    ? 'disabled'
                                    : '' }}
                            >
                                <i class="fa-solid fa-cart-shopping"></i>

                                <span>
                                    {{ $relatedProduct->stock_quantity > 0
                                        ? 'Add To Cart'
                                        : 'Out of Stock' }}
                                </span>
                            </button>

                        </form>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

@endif

</div>

@endsection

@push('styles')
<style>
    /* Customer Reviews accordion: desktop remains open */
    .pd-review-toggle-icon {
        display: none;
    }

    .pd-review-collapsible-content {
        display: block;
    }

    @media screen and (max-width: 768px) {
        .pd-review-summary {
            position: relative;
            cursor: pointer;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .pd-review-summary:focus-visible {
            outline: 2px solid #315efb;
            outline-offset: 4px;
            border-radius: 10px;
        }

        .pd-review-summary-text {
            min-width: 0;
            padding-right: 30px;
        }

        .pd-review-toggle-icon {
            position: absolute;
            top: 50%;
            right: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            color: #315efb;
            background: #eff6ff;
            font-size: 11px;
            transform: translateY(-50%);
        }

        .pd-review-toggle-icon i {
            transition: transform 0.25s ease;
        }

        .pd-review-collapsible-content {
            display: none;
            padding-top: 15px;
        }

        .pd-review-collapsible-content.review-content-open {
            display: block;
        }

        .pd-review-section.review-accordion-open
        .pd-review-toggle-icon i {
            transform: rotate(180deg);
        }

        .pd-review-section:not(.review-accordion-open)
        .pd-review-summary {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
            border-bottom: 0 !important;
        }
    }

    @media screen and (min-width: 769px) {
        .pd-review-collapsible-content {
            display: block !important;
        }

        .pd-review-summary {
            cursor: default;
        }
    }
</style>
@endpush

@push('scripts')

<script src="{{ asset(
    'frontend/js/product-details.js'
) }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const reviewSection = document.getElementById('product-reviews');
    const reviewToggle = document.getElementById('reviewToggle');
    const reviewContent = document.getElementById('reviewCollapsibleContent');

    if (!reviewSection || !reviewToggle || !reviewContent) {
        return;
    }

    const mobileBreakpoint = 768;

    function setReviewState(open) {
        reviewContent.classList.toggle('review-content-open', open);
        reviewSection.classList.toggle('review-accordion-open', open);
        reviewToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function toggleReviews() {
        if (window.innerWidth > mobileBreakpoint) {
            return;
        }

        setReviewState(
            !reviewContent.classList.contains('review-content-open')
        );
    }

    reviewToggle.addEventListener('click', toggleReviews);

    reviewToggle.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            toggleReviews();
        }
    });

    const shouldStartOpen = reviewContent.classList.contains(
        'review-content-open'
    );

    if (window.innerWidth <= mobileBreakpoint) {
        setReviewState(shouldStartOpen);
    } else {
        reviewToggle.setAttribute('aria-expanded', 'true');
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > mobileBreakpoint) {
            reviewToggle.setAttribute('aria-expanded', 'true');
            return;
        }

        reviewToggle.setAttribute(
            'aria-expanded',
            reviewContent.classList.contains('review-content-open')
                ? 'true'
                : 'false'
        );
    });
});
</script>

@endpush
