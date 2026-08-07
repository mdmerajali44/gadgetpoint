@extends('admin.layouts.app')

@section('title', 'Product Details')

@section('page-title', 'Product Details')

@section('content')

<style>
    .product-show-page,
    .product-show-page * {
        box-sizing: border-box;
    }

    .product-show-page {
        width: 100%;
    }

    .product-show-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px;
        margin-bottom: 22px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
    }

    .product-show-header h2 {
        margin: 0 0 6px;
        color: #12375b;
        font-size: 25px;
    }

    .product-show-header p {
        margin: 0;
        color: #7b8794;
        font-size: 14px;
    }

    .product-show-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-show-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 16px;
        border: 0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .product-back-btn {
        color: #12375b;
        background: #eef4fa;
    }

    .product-edit-link {
        color: #ffffff;
        background: #148df5;
    }

    .product-show-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
        gap: 22px;
        align-items: start;
    }

    .product-details-card {
        padding: 24px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
    }

    .product-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 15px;
        margin-bottom: 20px;
        border-bottom: 1px solid #e7edf3;
    }

    .product-card-title i {
        color: #087bec;
    }

    .product-card-title h3 {
        margin: 0;
        color: #12375b;
        font-size: 18px;
    }

    .product-main-image-box {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 400px;
        padding: 18px;
        background: #f7faff;
        border: 1px solid #e2eaf3;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-main-image-box img {
        display: block;
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 10px;
    }

    .product-image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        color: #9aa7b5;
    }

    .product-image-placeholder i {
        font-size: 55px;
    }

    .product-gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .product-gallery-item {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 110px;
        padding: 7px;
        border: 1px solid #dfe8f2;
        border-radius: 9px;
        background: #ffffff;
        cursor: pointer;
        overflow: hidden;
    }

    .product-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 6px;
    }

    .product-name {
        margin: 0 0 8px;
        color: #102f4e;
        font-size: 27px;
        line-height: 1.3;
    }

    .product-brand {
        margin: 0 0 18px;
        color: #7a8795;
        font-size: 14px;
    }

    .product-price-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .product-sale-price,
    .product-regular-price {
        color: #087bec;
        font-size: 25px;
        font-weight: 800;
    }

    .product-old-price {
        color: #9aa7b5;
        font-size: 15px;
    }

    .product-badge-row {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 22px;
    }

    .product-info-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-published {
        color: #187226;
        background: #e4f5e6;
    }

    .badge-draft {
        color: #8a6213;
        background: #fff3d5;
    }

    .badge-inactive {
        color: #a32c2c;
        background: #fde5e5;
    }

    .badge-stock {
        color: #167129;
        background: #e5f5e8;
    }

    .badge-featured {
        color: #b46700;
        background: #fff4d7;
    }

    .product-detail-list {
        display: grid;
        gap: 0;
        border: 1px solid #e4ebf2;
        border-radius: 10px;
        overflow: hidden;
    }

    .product-detail-row {
        display: grid;
        grid-template-columns: 165px minmax(0, 1fr);
        border-bottom: 1px solid #e4ebf2;
    }

    .product-detail-row:last-child {
        border-bottom: 0;
    }

    .product-detail-label,
    .product-detail-value {
        padding: 12px 14px;
        font-size: 13px;
    }

    .product-detail-label {
        color: #526477;
        font-weight: 700;
        background: #f7f9fc;
    }

    .product-detail-value {
        color: #1f3449;
        word-break: break-word;
    }

    .product-description {
        color: #405469;
        font-size: 14px;
        line-height: 1.8;
    }

    .product-description img {
        max-width: 100%;
    }

    .product-spec-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .product-spec-item {
        padding: 13px;
        border: 1px solid #e1e9f1;
        border-radius: 9px;
        background: #fafcff;
    }

    .product-spec-item span {
        display: block;
        margin-bottom: 5px;
        color: #7a8998;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .product-spec-item strong {
        color: #223b54;
        font-size: 13px;
        font-weight: 700;
    }

    .product-section-spacing {
        margin-top: 22px;
    }

    .product-manual-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #087bec;
        font-weight: 700;
        text-decoration: none;
    }

    @media (max-width: 1100px) {
        .product-show-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .product-show-header {
            flex-direction: column;
            align-items: stretch;
        }

        .product-show-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .product-gallery-grid,
        .product-spec-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .product-detail-row {
            grid-template-columns: 1fr;
        }

        .product-detail-label {
            padding-bottom: 5px;
        }

        .product-detail-value {
            padding-top: 5px;
        }
    }

    @media (max-width: 480px) {
        .product-gallery-grid,
        .product-spec-grid {
            grid-template-columns: 1fr;
        }

        .product-show-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="product-show-page">

    {{-- Header --}}
    <div class="product-show-header">

        <div>
            <h2>Product Details</h2>
            <p>View complete information about this product.</p>
        </div>

        <div class="product-show-actions">

            <a
                href="{{ route('admin.products.index') }}"
                class="product-show-btn product-back-btn"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <a
                href="{{ route('admin.products.edit', $product->id) }}"
                class="product-show-btn product-edit-link"
            >
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Product
            </a>

        </div>

    </div>

    <div class="product-show-grid">

        {{-- Left Column --}}
        <div>

            {{-- Images --}}
            <section class="product-details-card">

                <div class="product-card-title">
                    <i class="fa-regular fa-images"></i>
                    <h3>Product Images</h3>
                </div>

                <div class="product-main-image-box">

                    @if(
                        $product->image &&
                        file_exists(public_path($product->image))
                    )
                        <img
                            id="mainProductImage"
                            src="{{ asset($product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @else
                        <div class="product-image-placeholder">
                            <i class="fa-regular fa-image"></i>
                            <span>No product image available</span>
                        </div>
                    @endif

                </div>

                @if(!empty($product->gallery_images))
                    <div class="product-gallery-grid">

                        @if(
                            $product->image &&
                            file_exists(public_path($product->image))
                        )
                            <button
                                type="button"
                                class="product-gallery-item"
                                onclick="changeProductImage(
                                    @js(asset($product->image))
                                )"
                            >
                                <img
                                    src="{{ asset($product->image) }}"
                                    alt="{{ $product->name }}"
                                >
                            </button>
                        @endif

                        @foreach($product->gallery_images as $galleryImage)

                            @if(
                                $galleryImage &&
                                file_exists(public_path($galleryImage))
                            )
                                <button
                                    type="button"
                                    class="product-gallery-item"
                                    onclick="changeProductImage(
                                        @js(asset($galleryImage))
                                    )"
                                >
                                    <img
                                        src="{{ asset($galleryImage) }}"
                                        alt="{{ $product->name }}"
                                    >
                                </button>
                            @endif

                        @endforeach

                    </div>
                @endif

            </section>

            {{-- Description --}}
            <section class="product-details-card product-section-spacing">

                <div class="product-card-title">
                    <i class="fa-solid fa-align-left"></i>
                    <h3>Product Description</h3>
                </div>

                @if($product->short_description)
                    <p class="product-description">
                        {{ $product->short_description }}
                    </p>
                @endif

                <div class="product-description">
                    {!! $product->description ?: 'No description available.' !!}
                </div>

            </section>

            {{-- Specifications --}}
            <section class="product-details-card product-section-spacing">

                <div class="product-card-title">
                    <i class="fa-solid fa-list-check"></i>
                    <h3>Product Specifications</h3>
                </div>

                <div class="product-spec-grid">

                    @php
                        $specifications = [
                            'Color' => $product->color,
                            'Warranty' => $product->warranty,
                            'Return Policy' => $product->return_policy,
                            'Weight' => $product->weight,
                            'Dimensions' => $product->dimensions,
                            'Material' => $product->material,
                            'Country of Origin' => $product->country_of_origin,
                            'Operating System' => $product->operating_system,
                            'Connectivity' => $product->connectivity,
                            'Battery Capacity' => $product->battery_capacity,
                            'Charging Time' => $product->charging_time,
                            'Bluetooth Version' => $product->bluetooth_version,
                            'Power Source' => $product->power_source,
                        ];
                    @endphp

                    @forelse(
                        array_filter($specifications) as $label => $value
                    )
                        <div class="product-spec-item">
                            <span>{{ $label }}</span>
                            <strong>{{ $value }}</strong>
                        </div>
                    @empty
                        <p>No specifications available.</p>
                    @endforelse

                </div>

                @if($product->additional_specifications)
                    <div class="product-description product-section-spacing">
                        {!! nl2br(e($product->additional_specifications)) !!}
                    </div>
                @endif

            </section>

        </div>

        {{-- Right Column --}}
        <div>

            {{-- Main Information --}}
            <section class="product-details-card">

                <h1 class="product-name">{{ $product->name }}</h1>

                <p class="product-brand">
                    {{ $product->brand_name ?? 'No Brand' }}

                    @if($product->model_number)
                        — {{ $product->model_number }}
                    @endif
                </p>

                <div class="product-price-box">

                    @if($product->sale_price)
                        <span class="product-sale-price">
                            ৳{{ number_format($product->sale_price, 2) }}
                        </span>

                        <del class="product-old-price">
                            ৳{{ number_format($product->regular_price, 2) }}
                        </del>
                    @else
                        <span class="product-regular-price">
                            ৳{{ number_format($product->regular_price, 2) }}
                        </span>
                    @endif

                </div>

                <div class="product-badge-row">

                    <span class="product-info-badge
                        {{ $product->status === 'published'
                            ? 'badge-published'
                            : ($product->status === 'draft'
                                ? 'badge-draft'
                                : 'badge-inactive') }}"
                    >
                        {{ ucfirst($product->status) }}
                    </span>

                    <span class="product-info-badge badge-stock">
                        {{ $product->stock_quantity }} in stock
                    </span>

                    @if($product->is_featured)
                        <span class="product-info-badge badge-featured">
                            <i class="fa-solid fa-star"></i>
                            Featured
                        </span>
                    @endif

                </div>

                <div class="product-detail-list">

                    <div class="product-detail-row">
                        <div class="product-detail-label">SKU</div>
                        <div class="product-detail-value">
                            {{ $product->sku }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Category</div>
                        <div class="product-detail-value">
                            {{ $product->category->name ?? 'No Category' }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Purchase Price</div>
                        <div class="product-detail-value">
                            ৳{{ number_format($product->purchase_price, 2) }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Regular Price</div>
                        <div class="product-detail-value">
                            ৳{{ number_format($product->regular_price, 2) }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Sale Price</div>
                        <div class="product-detail-value">
                            {{ $product->sale_price
                                ? '৳' . number_format($product->sale_price, 2)
                                : 'Not set' }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Stock Quantity</div>
                        <div class="product-detail-value">
                            {{ $product->stock_quantity }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Low Stock Alert</div>
                        <div class="product-detail-value">
                            {{ $product->low_stock_quantity }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Stock Status</div>
                        <div class="product-detail-value">
                            {{ ucwords(str_replace('_', ' ', $product->stock_status)) }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Slug</div>
                        <div class="product-detail-value">
                            {{ $product->slug }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Tags</div>
                        <div class="product-detail-value">
                            {{ $product->tags ?: 'No tags' }}
                        </div>
                    </div>

                </div>

            </section>

            {{-- Additional Information --}}
            <section class="product-details-card product-section-spacing">

                <div class="product-card-title">
                    <i class="fa-solid fa-circle-info"></i>
                    <h3>Additional Information</h3>
                </div>

                <div class="product-detail-list">

                    <div class="product-detail-row">
                        <div class="product-detail-label">Highlight</div>
                        <div class="product-detail-value">
                            {{ $product->product_highlight ?: 'Not set' }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Publish Type</div>
                        <div class="product-detail-value">
                            {{ ucfirst($product->publish_type) }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Published At</div>
                        <div class="product-detail-value">
                            {{ $product->published_at
                                ? $product->published_at->format('d M Y, h:i A')
                                : 'Not published' }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Created At</div>
                        <div class="product-detail-value">
                            {{ $product->created_at->format('d M Y, h:i A') }}
                        </div>
                    </div>

                    @if($product->video_link)
                        <div class="product-detail-row">
                            <div class="product-detail-label">Video Link</div>
                            <div class="product-detail-value">
                                <a
                                    href="{{ $product->video_link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Open Video
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($product->user_manual)
                        <div class="product-detail-row">
                            <div class="product-detail-label">User Manual</div>
                            <div class="product-detail-value">
                                <a
                                    href="{{ asset('storage/' . $product->user_manual) }}"
                                    target="_blank"
                                    class="product-manual-link"
                                >
                                    <i class="fa-solid fa-file-pdf"></i>
                                    View PDF
                                </a>
                            </div>
                        </div>
                    @endif

                </div>

            </section>

            {{-- SEO --}}
            <section class="product-details-card product-section-spacing">

                <div class="product-card-title">
                    <i class="fa-solid fa-bullhorn"></i>
                    <h3>SEO Information</h3>
                </div>

                <div class="product-detail-list">

                    <div class="product-detail-row">
                        <div class="product-detail-label">SEO Title</div>
                        <div class="product-detail-value">
                            {{ $product->seo_title ?: 'Not set' }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Meta Description</div>
                        <div class="product-detail-value">
                            {{ $product->meta_description ?: 'Not set' }}
                        </div>
                    </div>

                    <div class="product-detail-row">
                        <div class="product-detail-label">Meta Keywords</div>
                        <div class="product-detail-value">
                            {{ $product->meta_keywords ?: 'Not set' }}
                        </div>
                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    function changeProductImage(imageUrl) {
        const mainImage = document.getElementById('mainProductImage');

        if (mainImage) {
            mainImage.src = imageUrl;
        }
    }
</script>

@endpush