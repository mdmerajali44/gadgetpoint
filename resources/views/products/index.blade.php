@extends('layouts.app')

@section('title', 'Shop - ElectroShop')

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
                                {{ request('category') === $category->slug
                                    ? 'selected'
                                    : '' }}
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
                            {{ request('sort', 'latest') === 'latest'
                                ? 'selected'
                                : '' }}
                        >
                            Latest Products
                        </option>

                        <option
                            value="price_low"
                            {{ request('sort') === 'price_low'
                                ? 'selected'
                                : '' }}
                        >
                            Price: Low to High
                        </option>

                        <option
                            value="price_high"
                            {{ request('sort') === 'price_high'
                                ? 'selected'
                                : '' }}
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
                        {{ $products->total() }}
                        {{ Str::plural('product', $products->total()) }}
                        found
                    </p>
                </div>
            </div>

            <div class="product-grid shop-product-grid">

                @forelse($products as $product)

                    <article class="product-card">

                        {{-- Discount Badge --}}
                        @if(
                            $product->sale_price &&
                            $product->regular_price > 0
                        )
                            @php
                                $discountPercentage = round(
                                    (
                                        (
                                            $product->regular_price -
                                            $product->sale_price
                                        ) /
                                        $product->regular_price
                                    ) * 100
                                );
                            @endphp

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
                            href="{{ route(
                                'products.show',
                                $product->slug
                            ) }}"
                            class="product-img"
                        >
                            @if(
                                $product->image &&
                                file_exists(
                                    public_path($product->image)
                                )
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

                        {{-- Category --}}
                        <span class="product-category-name">
                            {{ $product->category->name
                                ?? 'Uncategorized' }}
                        </span>

                        {{-- Product Name --}}
                        <h3>
                            <a
                                href="{{ route(
                                    'products.show',
                                    $product->slug
                                ) }}"
                            >
                                {{ Str::limit(
                                    $product->name,
                                    48
                                ) }}
                            </a>
                        </h3>

                        {{-- Price --}}
                        <div class="price">

                            @if($product->sale_price)

                                <span>
                                    ৳{{ number_format(
                                        $product->sale_price,
                                        2
                                    ) }}
                                </span>

                                <del>
                                    ৳{{ number_format(
                                        $product->regular_price,
                                        2
                                    ) }}
                                </del>

                            @else

                                <span>
                                    ৳{{ number_format(
                                        $product->regular_price,
                                        2
                                    ) }}
                                </span>

                            @endif

                        </div>

                        {{-- View Button --}}
                        <a
                            href="{{ route(
                                'products.show',
                                $product->slug
                            ) }}"
                            class="view-btn"
                        >
                            <i class="fa-solid fa-eye"></i>
                            View Product
                        </a>

                    </article>

                @empty

                    <div class="empty-state">
                        <i class="fa-solid fa-box-open"></i>
                        <p>No product matched your search.</p>
                    </div>

                @endforelse

            </div>

            {{-- Pagination --}}
            @if($products->hasPages())
                <div class="frontend-pagination">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </section>

</div>

@endsection
