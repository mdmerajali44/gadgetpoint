@extends('layouts.app')

@section('title', 'ElectroShop - Home')

@section(
    'meta_description',
    'Discover featured electronics, popular categories and exclusive offers at ElectroShop.'
)

@section('content')

<section class="hero">
    <div class="hero-box">

        <div class="hero-left">
            <span class="offer">
                <i class="fa-solid fa-fire"></i>
                New Collection 2026
            </span>

            <h1>
                Upgrade Your
                <br>
                <span>Tech Life</span>
            </h1>

            <p>
                Discover the latest electronics with premium quality products,
                exclusive discounts and lightning-fast delivery.
            </p>

            <a href="{{ route('products.index') }}" class="shop-btn">
                Shop Now
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="hero-right">

            <div class="slider" id="heroSlider">

                @forelse($sliderProducts as $index => $heroProduct)

                    <a
                        href="{{ route('products.show', $heroProduct->slug) }}"
                        class="slide {{ $index === 0 ? 'active' : '' }}"
                    >
                        @if(
                            $heroProduct->image &&
                            file_exists(public_path($heroProduct->image))
                        )
                            <img
                                src="{{ asset($heroProduct->image) }}"
                                alt="{{ $heroProduct->name }}"
                            >
                        @else
                            <div class="hero-image-placeholder">
                                <i class="fa-regular fa-image"></i>
                                <span>{{ $heroProduct->name }}</span>
                            </div>
                        @endif
                    </a>

                @empty

                    <div class="slide active">
                        <div class="hero-image-placeholder">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span>Add published products from the admin panel</span>
                        </div>
                    </div>

                @endforelse

            </div>

            <div class="badge badge1">
                <i class="fa-solid fa-award"></i>

                <div>
                    <h4>Best Prices</h4>
                    <p>Guaranteed</p>
                </div>
            </div>

            <div class="badge badge2">
                <i class="fa-solid fa-truck-fast"></i>

                <div>
                    <h4>Fast Delivery</h4>
                    <p>Across Country</p>
                </div>
            </div>

            @if($sliderProducts->count() > 1)

                <div class="slider-dots">

                    @foreach($sliderProducts as $index => $heroProduct)

                        <button
                            type="button"
                            class="dot {{ $index === 0 ? 'active' : '' }}"
                            aria-label="Show slide {{ $index + 1 }}"
                        ></button>

                    @endforeach

                </div>

            @endif

        </div>

    </div>
</section>

<section class="categories" id="categories">

    <div class="section-heading">
        <h2>Shop By Category</h2>
        <p>Choose your favourite electronics</p>
    </div>

    <div class="category-container">

    @php
        $categoryStyles = [
            'pink',
            'blue',
            'green',
            'yellow',
            'orange',
            'purple',
        ];

        $categoryIcons = [
            'fa-mobile-screen-button',
            'fa-laptop',
            'fa-headphones',
            'fa-camera',
            'fa-gamepad',
            'fa-tv',
        ];
    @endphp

    @forelse($categories as $index => $category)

        <a
            href="{{ route('products.index', [
                'category' => $category->slug,
            ]) }}"
            class="category-card
                {{ $categoryStyles[
                    $index % count($categoryStyles)
                ] }}"
        >

            <div class="category-image">

                @if(
                    $category->image &&
                    file_exists(public_path($category->image))
                )
                    <img
                        src="{{ asset($category->image) }}"
                        alt="{{ $category->name }}"
                    >
                @else
                    <div class="category-image-placeholder">
                        <i class="fa-solid
                            {{ $categoryIcons[
                                $index % count($categoryIcons)
                            ] }}">
                        </i>
                    </div>
                @endif

            </div>

            <h3>{{ $category->name }}</h3>

            <span>
                {{ $category->published_products_count }}

                {{ Str::plural(
                    'Product',
                    $category->published_products_count
                ) }}
            </span>

        </a>

    @empty

        <div class="empty-home-state">
            <i class="fa-solid fa-layer-group"></i>
            <p>No active category found.</p>
        </div>

    @endforelse

</div>
</section>

<section class="products" id="featured-products">

    <div class="title-row">

        <div>
            <h2>Featured Products</h2>
            <p>Hand-picked products for you</p>
        </div>

        <a href="{{ route('products.index') }}" class="view-all">
            View All
        </a>

    </div>

    <div class="product-grid">

        @forelse($featuredProducts as $product)

            @php
                $hasDiscount =
                    $product->sale_price &&
                    $product->regular_price > $product->sale_price;

                $discountPercent = $hasDiscount
                    ? round(
                        (
                            (
                                $product->regular_price -
                                $product->sale_price
                            ) /
                            $product->regular_price
                        ) * 100
                    )
                    : null;

                $displayPrice =
                    $product->sale_price ?: $product->regular_price;

                $averageRating = round(
                    (float) ($product->average_rating ?? 0),
                    1
                );

                $reviewCount = (int) (
                    $product->review_count ?? 0
                );
            @endphp

            <article class="product-card">

                @if($hasDiscount)

                    <span class="sale red">
                        -{{ $discountPercent }}%
                    </span>

                @elseif($product->is_featured)

                    <span class="sale blue">
                        Featured
                    </span>

                @endif

                <a
                    href="{{ route('products.show', $product->slug) }}"
                    class="product-img"
                >
                    @if(
                        $product->image &&
                        file_exists(public_path($product->image))
                    )
                        <img
                            src="{{ asset($product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @else
                        <div class="product-image-placeholder">
                            <i class="fa-regular fa-image"></i>
                        </div>
                    @endif
                </a>

                <div class="product-title-rating">

                    <h3>
                        <a href="{{ route(
                            'products.show',
                            $product->slug
                        ) }}">
                            {{ Str::limit($product->name, 30) }}
                        </a>
                    </h3>

                    <div
                        class="rating"
                        aria-label="{{ $averageRating }} out of 5 stars"
                        title="{{ $averageRating }} out of 5 from {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}"
                    >
                        @for($star = 1; $star <= 5; $star++)

                            @if($averageRating >= $star)

                                <i class="fa-solid fa-star"></i>

                            @elseif($averageRating >= ($star - 0.5))

                                <i class="fa-solid fa-star-half-stroke"></i>

                            @else

                                <i class="fa-regular fa-star"></i>

                            @endif

                        @endfor

                        <span class="rating-count">
                            ({{ $reviewCount }})
                        </span>
                    </div>

                </div>

                <div class="price">

                    <span>
                        ৳{{ number_format($displayPrice, 2) }}
                    </span>

                    @if($hasDiscount)

                        <del>
                            ৳{{ number_format(
                                $product->regular_price,
                                2
                            ) }}
                        </del>

                    @endif

                </div>

                <div class="product-card-actions">

                    <a
                        href="{{ route(
                            'products.show',
                            $product->slug
                        ) }}"
                        class="details-btn"
                    >
                        <i class="fa-regular fa-eye"></i>
                        Details
                    </a>

                    <button
                        type="button"
                        class="cart-btn"
                        data-product-id="{{ $product->id }}"
                        {{ $product->stock_quantity <= 0
                            ? 'disabled'
                            : '' }}
                    >
                        <i class="fa-solid fa-cart-shopping"></i>

                        {{ $product->stock_quantity > 0
                            ? 'Add To Cart'
                            : 'Out of Stock' }}
                    </button>

                </div>

            </article>

        @empty

            <div class="empty-home-state product-empty-state">
                <i class="fa-solid fa-box-open"></i>
                <h3>No published products found</h3>
                <p>Add and publish products from the admin panel.</p>
            </div>

        @endforelse

    </div>
</section>

<section class="service-strip">

    <div class="service-item">
        <i class="fa-solid fa-truck-fast"></i>

        <div>
            <h3>Fast Delivery</h3>
            <p>Nationwide delivery service</p>
        </div>
    </div>

    <div class="service-item">
        <i class="fa-solid fa-shield-halved"></i>

        <div>
            <h3>Secure Shopping</h3>
            <p>Your information stays protected</p>
        </div>
    </div>

    <div class="service-item">
        <i class="fa-solid fa-rotate-left"></i>

        <div>
            <h3>Easy Return</h3>
            <p>Simple return and replacement</p>
        </div>
    </div>

    <div class="service-item">
        <i class="fa-solid fa-headset"></i>

        <div>
            <h3>Customer Support</h3>
            <p>We are ready to help</p>
        </div>
    </div>

</section>

@endsection