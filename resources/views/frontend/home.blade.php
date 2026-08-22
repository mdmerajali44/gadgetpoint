@extends('layouts.app')

@section('title', 'GadgetPoint - Home')

@section(
    'meta_description',
    'Discover featured electronics, popular categories and exclusive offers at GadgetPoint.'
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

            <article class="product-card" style="display: flex; flex-direction: column; height: 100%; padding: 12px; box-sizing: border-box;">

                {{-- Discount Badge --}}
                @if($hasDiscount)

                    <span class="sale red">
                        -{{ $discountPercent }}%
                    </span>

                @elseif($product->is_featured)

                    <span class="sale blue">
                        Featured
                    </span>

                @endif

                {{-- Product Image --}}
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

                {{-- Category Name --}}
                <span class="product-category-name" style="margin-bottom: 2px; text-align: center;">
                    {{ $product->category->name ?? 'Uncategorized' }}
                </span>

                {{-- Product Name --}}
                <h3 style="margin: 6px 0; font-size: 14px; font-weight: 600; line-height: 1.2; text-align: center;">
                    <a href="{{ route('products.show', $product->slug) }}" style="text-decoration: none; color: inherit;">
                        {{ Str::limit($product->name, 30) }}
                    </a>
                </h3>

                {{-- Rating --}}
                <div 
                    style="display: flex; align-items: center; justify-content: flex-end; gap: 2px; font-size: 11px; color: #f59e0b; width: 100%; margin: 6px 0;"
                    aria-label="{{ $averageRating }} out of 5 stars"
                    title="{{ $averageRating }} out of 5 from {{ $reviewCount }} reviews"
                >
                    @for($star = 1; $star <= 5; $star++)

                        @if($averageRating >= $star)

                            <i class="fa-solid fa-star"></i>

                        @elseif($averageRating >= ($star - 0.5))

                            <i class="fa-solid fa-star-half-stroke"></i>

                        @else

                            <i class="fa-regular fa-star" style="color: #d1d5db;"></i>

                        @endif

                    @endfor

                    <span style="color: #6b7280; font-size: 10px; margin-left: 2px;">({{ $reviewCount }})</span>
                </div>

                {{-- Price --}}
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 10px;">

                    <span style="font-size: 15px; font-weight: 700; color: #2563eb;">
                        ৳{{ number_format($displayPrice, 2) }}
                    </span>

                    @if($hasDiscount)

                        <del style="font-size: 12px; color: #9ca3af;">
                            ৳{{ number_format(
                                $product->regular_price,
                                2
                            ) }}
                        </del>

                    @endif

                </div>

                {{-- Action Buttons --}}
                <div style="margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 6px; width: 100%; box-sizing: border-box; padding-top: 8px;">

                    {{-- Details Button --}}
                    <a
                        href="{{ route('products.show', $product->slug) }}"
                        style="flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; gap: 4px; padding: 5px 10px; font-size: 11px; font-weight: 500; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 50px; text-decoration: none; white-space: nowrap; height: 32px; box-sizing: border-box;"
                    >
                        <i class="fa-regular fa-eye" style="font-size: 11px;"></i>
                        Details
                    </a>

                    {{-- Add To Cart Form --}}
                    <form
                        action="{{ route('cart.add', $product->id) }}"
                        method="POST"
                        style="flex: 1 1 auto; min-width: 0; margin: 0; display: flex;"
                    >
                        @csrf

                        <input type="hidden" name="quantity" value="1">

                        <button
                            type="submit"
                            style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 5px 8px; font-size: 11px; font-weight: 600; color: #ffffff; background-color: #3b82f6; border: none; border-radius: 50px; cursor: pointer; white-space: nowrap; height: 32px; box-sizing: border-box;"
                            data-product-id="{{ $product->id }}"
                            {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}
                        >
                            <i class="fa-solid fa-cart-shopping" style="font-size: 11px;"></i>
                            {{ $product->stock_quantity > 0 ? 'Add To Cart' : 'Out of Stock' }}
                        </button>
                    </form>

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