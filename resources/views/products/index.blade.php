@extends('layouts.app')

@section('title', 'Shop - GadgetPoint')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('frontend/css/productindex.css') }}">
@endpush

@section('content')

<div class="site-wrapper shop-page">

    <section class="shop-content">

        {{-- Filter Sidebar --}}
        <aside class="shop-sidebar">

            <form action="{{ route('products.index') }}" method="GET">

                <div class="filter-card">
                    <h3>Search Product</h3>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Name, SKU or brand"
                    >
                </div>

                <div class="filter-card">
                    <h3>Category</h3>

                    <select name="category">
                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->slug }}"
                                {{ request('category') === $category->slug ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-card">
                    <h3>Sort Products</h3>

                    <select name="sort">
                        <option
                            value="latest"
                            {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}
                        >
                            Latest Products
                        </option>

                        <option
                            value="price_low"
                            {{ request('sort') === 'price_low' ? 'selected' : '' }}
                        >
                            Price: Low to High
                        </option>

                        <option
                            value="price_high"
                            {{ request('sort') === 'price_high' ? 'selected' : '' }}
                        >
                            Price: High to Low
                        </option>
                    </select>
                </div>

                <button type="submit" class="filter-submit-btn">
                    <i class="fa-solid fa-filter"></i>
                    Apply Filter
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="filter-reset-btn"
                >
                    Reset Filter
                </a>

            </form>

        </aside>

        {{-- Product Area --}}
        <div class="shop-products-area">

            <div class="shop-result-header">
                <div>
                    <h2>All Products</h2>

                    <p>
                        {{ $productTotal }}
                        {{ Str::plural('product', $productTotal) }}
                        found
                    </p>
                </div>
            </div>

            <div class="category-product-rows">

                @forelse($categoryRows as $row)

                    <section class="category-product-row">

                        <div class="category-row-header">

                            <div>
                                <h2>{{ $row['category']->name }}</h2>

                                <p>
                                    {{ $row['products']->count() }}
                                    {{ Str::plural('product', $row['products']->count()) }}
                                </p>
                            </div>

                            <a
                                href="{{ route('products.index', [
                                    'category' => $row['category']->slug
                                ]) }}"
                                class="category-view-all"
                            >
                                View All
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>

                        <div
                            class="category-product-viewport"
                            data-category-slider
                        >

                            <div class="category-product-track shop-product-grid">

                                @foreach($row['products'] as $product)

                                    @php
                                        $hasDiscount =
                                            $product->sale_price &&
                                            $product->regular_price > $product->sale_price;

                                        $discountPercentage = $hasDiscount
                                            ? round(
                                                (
                                                    ($product->regular_price - $product->sale_price)
                                                    / $product->regular_price
                                                ) * 100
                                            )
                                            : null;

                                        $displayPrice =
                                            $product->sale_price
                                            ?: $product->regular_price;

                                        $averageRating = round(
                                            (float) ($product->average_rating ?? 0),
                                            1
                                        );

                                        $reviewCount =
                                            (int) ($product->review_count ?? 0);
                                    @endphp

                                    <article class="product-card product-index-card">

                                        {{-- Discount Badge --}}
                                        @if($hasDiscount)

                                            <span class="sale red">
                                                -{{ $discountPercentage }}%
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

                                                <div class="image-placeholder">
                                                    <i class="fa-regular fa-image"></i>
                                                </div>

                                            @endif
                                        </a>

                                        {{-- Category Name --}}
                                        <span class="product-category-name">
                                            {{ $product->category->name ?? 'Uncategorized' }}
                                        </span>

                                        {{-- Product Name --}}
                                        <h3 class="product-index-name">
                                            <a
                                                href="{{ route('products.show', $product->slug) }}"
                                            >
                                                {{ Str::limit($product->name, 30) }}
                                            </a>
                                        </h3>

                                        {{-- Rating --}}
                                        <div
                                            class="mobile-product-rating"
                                            aria-label="{{ $averageRating }} out of 5 stars"
                                            title="{{ $averageRating }} out of 5 from {{ $reviewCount }} reviews"
                                        >

                                            @for($star = 1; $star <= 5; $star++)

                                                @if($averageRating >= $star)

                                                    <i class="fa-solid fa-star filled-star"></i>

                                                @elseif($averageRating >= ($star - 0.5))

                                                    <i class="fa-solid fa-star-half-stroke filled-star"></i>

                                                @else

                                                    <i class="fa-regular fa-star empty-star"></i>

                                                @endif

                                            @endfor

                                            <span class="rating-count">
                                                ({{ $reviewCount }})
                                            </span>

                                        </div>

                                        {{-- Price --}}
                                        <div class="mobile-product-price">

                                            <span class="mobile-current-price">
                                                ৳{{ number_format($displayPrice, 2) }}
                                            </span>

                                            @if($hasDiscount)

                                                <del class="mobile-regular-price">
                                                    ৳{{ number_format($product->regular_price, 2) }}
                                                </del>

                                            @endif

                                        </div>

                                        {{-- Action Buttons --}}
                                        <div class="mobile-product-actions">

                                            <a
                                                href="{{ route('products.show', $product->slug) }}"
                                                class="mobile-details-button"
                                            >
                                                <i class="fa-regular fa-eye"></i>
                                                <span>Details</span>
                                            </a>

                                            <form
                                                action="{{ route('cart.add', $product->id) }}"
                                                method="POST"
                                                class="mobile-cart-form"
                                            >
                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="quantity"
                                                    value="1"
                                                >

                                                <button
                                                    type="submit"
                                                    class="mobile-cart-button"
                                                    data-product-id="{{ $product->id }}"
                                                    {{ $product->stock_quantity <= 0
                                                        ? 'disabled'
                                                        : '' }}
                                                >
                                                    <i class="fa-solid fa-cart-shopping"></i>

                                                    <span>
                                                        {{ $product->stock_quantity > 0
                                                            ? 'Add To Cart'
                                                            : 'Out of Stock' }}
                                                    </span>
                                                </button>

                                            </form>

                                        </div>

                                    </article>

                                @endforeach

                            </div>

                        </div>

                    </section>

                @empty

                    <div class="empty-state">
                        <i class="fa-solid fa-box-open"></i>

                        <p>No product matched your search.</p>
                    </div>

                @endforelse

            </div>

        </div>

    </section>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/category-product-slider.js') }}"></script>
@endpush