@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('page-title', 'Edit Product')

@section('content')

<div class="product-create-page">

    {{-- Page Header --}}
    <div class="product-create-header">

        <div class="product-header-left">

            <div class="product-header-icon">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>

            <div>
                <h2>Edit Product</h2>
                <p>Update the product details, images, stock and publishing information.</p>
            </div>

        </div>

        <a href="{{ route('admin.products.index') }}"
           class="product-back-btn">

            <i class="fa-solid fa-arrow-left"></i>
            Back to Products

        </a>

    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please correct the following errors:</strong>

            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          id="productEditForm">

        @csrf
        @method('PUT')

        <div class="product-create-layout">

            {{-- Main Content --}}
            <div class="product-main-column">

                {{-- Basic Information --}}
                <section class="product-form-section">

                    <div class="product-section-title">

                        <span class="section-number">1</span>

                        <h3>Basic Information</h3>

                    </div>

                    <div class="product-form-grid">

                        <div class="form-group">
                            <label for="name">
                                Product Name
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                required
                                value="{{ old('name', $product->name) }}"
                                placeholder="e.g. Wireless Bluetooth Headphones"
                            >

                            @error('name')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="category_id">
                                Category
                                <span class="required">*</span>
                            </label>

                            <select name="category_id" id="category_id" required>
                                <option value="">Select Category</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="brand_name">
                                Brand Name
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="brand_name"
                                id="brand_name"
                                required
                                value="{{ old('brand_name', $product->brand_name) }}"
                                placeholder="e.g. Sony, Apple, Samsung"
                            >

                            @error('brand_name')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="model_number">
                                Model Number
                            </label>

                            <input
                                type="text"
                                name="model_number"
                                id="model_number"
                                value="{{ old('model_number', $product->model_number) }}"
                                placeholder="e.g. WH-1000XM5"
                            >

                            @error('model_number')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sku">
                                SKU / Product Code
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="sku"
                                id="sku"
                                required
                                value="{{ old('sku', $product->sku) }}"
                                placeholder="e.g. ELEC-HP-001"
                            >

                            @error('sku')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tags">
                                Tags
                            </label>

                            <input
                                type="text"
                                name="tags"
                                id="tags"
                                value="{{ old('tags', $product->tags) }}"
                                placeholder="e.g. bluetooth, wireless, headphones"
                            >

                            @error('tags')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                </section>

                {{-- Pricing and Stock --}}
                <section class="product-form-section">

                    <div class="product-section-title">

                        <span class="section-number">2</span>

                        <h3>Pricing & Stock</h3>

                    </div>

                    <div class="product-form-grid product-grid-three">

                        <div class="form-group">
                            <label for="regular_price">
                                Regular Price (৳)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="regular_price"
                                id="regular_price"
                                required
                                value="{{ old('regular_price', $product->regular_price) }}"
                                placeholder="2999.00"
                            >

                            @error('regular_price')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sale_price">
                                Discount Price (৳)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="sale_price"
                                id="sale_price"
                                value="{{ old('sale_price', $product->sale_price) }}"
                                placeholder="2499.00"
                            >

                            @error('sale_price')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="purchase_price">
                                Cost Price (৳)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="purchase_price"
                                id="purchase_price"
                                value="{{ old('purchase_price', $product->purchase_price) }}"
                                placeholder="1800.00"
                            >

                            @error('purchase_price')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="stock_quantity">
                                Stock Quantity
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                min="0"
                                name="stock_quantity"
                                id="stock_quantity"
                                required
                                value="{{ old('stock_quantity', $product->stock_quantity) }}"
                            >

                            @error('stock_quantity')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="low_stock_quantity">
                                Low Stock Alert
                            </label>

                            <input
                                type="number"
                                min="0"
                                name="low_stock_quantity"
                                id="low_stock_quantity"
                                value="{{ old('low_stock_quantity', $product->low_stock_quantity) }}"
                            >

                            @error('low_stock_quantity')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="stock_status">
                                Stock Status
                                <span class="required">*</span>
                            </label>

                            <select name="stock_status" id="stock_status" required>
                                <option
                                    value="in_stock"
                                    {{ old('stock_status', $product->stock_status) === 'in_stock' ? 'selected' : '' }}
                                >
                                    In Stock
                                </option>

                                <option
                                    value="out_of_stock"
                                    {{ old('stock_status', $product->stock_status) === 'out_of_stock' ? 'selected' : '' }}
                                >
                                    Out of Stock
                                </option>

                                <option
                                    value="pre_order"
                                    {{ old('stock_status', $product->stock_status) === 'pre_order' ? 'selected' : '' }}
                                >
                                    Pre-order
                                </option>
                            </select>

                            @error('stock_status')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                </section>
                {{-- Product Images --}}
                <section class="product-form-section">

                    <div class="product-section-title">
                        <span class="section-number">3</span>
                        <h3>Product Images</h3>
                    </div>

                    <div class="product-image-grid">

                        {{-- Main Image --}}
                        <label class="product-image-upload main-product-image">
                            <input
                                type="file"
                                name="image"
                                id="mainImageInput"
                                accept=".jpg,.jpeg,.png,.webp"
                                hidden
                            >

                            <div class="image-upload-icon">
                                <i class="fa-regular fa-image"></i>
                            </div>

                            <strong>Main Image</strong>
                            <span>Choose File</span>
                            <small>Recommended 800×800 px</small>

                            <img
                                id="mainImagePreview"
                                class="product-image-preview"
                                src="{{ $product->image ? asset($product->image) : '' }}"
                                alt="{{ $product->name }} main image"
                                style="{{ $product->image ? 'display:block;' : 'display:none;' }}"
                            >
                        </label>

                        @php
                            $existingGalleryImages = old(
                                'existing_gallery_images',
                                $product->gallery_images ?? []
                            );
                        @endphp

                        @for($imageNumber = 1; $imageNumber <= 4; $imageNumber++)
                            @php
                                $existingGalleryImage = $existingGalleryImages[$imageNumber - 1] ?? null;
                            @endphp

                            <label class="product-image-upload">
                                <input
                                    type="file"
                                    name="gallery_images[{{ $imageNumber - 1 }}]"
                                    class="gallery-image-input"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    hidden
                                >

                                <div class="image-upload-icon">
                                    <i class="fa-regular fa-image"></i>
                                </div>

                                <strong>Image {{ $imageNumber }}</strong>
                                <span>{{ $existingGalleryImage ? 'Replace Image' : 'Choose File' }}</span>
                                <small>Recommended 800×800 px</small>

                                <img
                                    class="product-image-preview gallery-preview"
                                    src="{{ $existingGalleryImage ? asset($existingGalleryImage) : '' }}"
                                    alt="Gallery image {{ $imageNumber }} preview"
                                    style="{{ $existingGalleryImage ? 'display:block;' : 'display:none;' }}"
                                >
                            </label>
                        @endfor

                    </div>

                    @error('image')
                        <span class="server-error">{{ $message }}</span>
                    @enderror

                    @error('gallery_images')
                        <span class="server-error">{{ $message }}</span>
                    @enderror

                    @error('gallery_images.*')
                        <span class="server-error">{{ $message }}</span>
                    @enderror

                    <p class="product-form-note">
                        নতুন image নির্বাচন না করলে পুরোনো image অপরিবর্তিত থাকবে। সর্বোচ্চ ৫টি image: ১টি main এবং ৪টি gallery image। সব image
                        WebP format-এ convert হয়ে 100 KB-এর নিচে compress হবে এবং
                        public/images/products folder-এ save হবে।
                    </p>

                </section>

                {{-- Product Description --}}
                <section class="product-form-section">

                    <div class="product-section-title">

                        <span class="section-number">4</span>

                        <h3>Product Description</h3>

                    </div>

                    <div class="description-grid">

                        <div class="form-group">
                            <label for="short_description">
                                Short Description
                            </label>

                            <textarea
                                name="short_description"
                                id="short_description"
                                maxlength="160"
                                placeholder="Write short description about the product..."
                            >{{ old('short_description', $product->short_description) }}</textarea>

                            <div class="character-counter">
                                <span id="shortDescriptionCount">0</span>/160
                            </div>

                            @error('short_description')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">
                                Full Description
                                <span class="required">*</span>
                            </label>

                            <div class="description-editor">

                                <div class="description-toolbar">
                                    <button type="button" data-command="bold">
                                        <i class="fa-solid fa-bold"></i>
                                    </button>

                                    <button type="button" data-command="italic">
                                        <i class="fa-solid fa-italic"></i>
                                    </button>

                                    <button type="button" data-command="underline">
                                        <i class="fa-solid fa-underline"></i>
                                    </button>

                                    <button type="button" data-command="insertUnorderedList">
                                        <i class="fa-solid fa-list-ul"></i>
                                    </button>

                                    <button type="button" data-command="insertOrderedList">
                                        <i class="fa-solid fa-list-ol"></i>
                                    </button>
                                </div>

                                <div
                                    id="descriptionEditor"
                                    class="description-editor-content"
                                    contenteditable="true"
                                    data-placeholder="Write full product description, features and usage..."
                                >{!! old('description', $product->description) !!}</div>

                                <textarea
                                    name="description"
                                    id="description"
                                    hidden
                                >{{ old('description', $product->description) }}</textarea>

                            </div>

                            @error('description')
                                <span class="server-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                </section>

                {{-- Product Specifications --}}
                <section class="product-form-section">

                    <div class="product-section-title">

                        <span class="section-number">5</span>

                        <h3>Product Specifications</h3>

                    </div>

                    <div class="product-specification-tabs">

                        <button
                            type="button"
                            class="specification-tab active"
                            data-target="generalSpecifications"
                        >
                            General Specifications
                        </button>

                        <button
                            type="button"
                            class="specification-tab"
                            data-target="electronicSpecifications"
                        >
                            Electronic Specific
                        </button>

                        <button
                            type="button"
                            class="specification-tab"
                            data-target="otherSpecifications"
                        >
                            Other
                        </button>

                    </div>

                    <div
                        id="generalSpecifications"
                        class="specification-content active"
                    >

                        <div class="product-form-grid product-grid-three">

                            <div class="form-group">
                                <label for="color">Color</label>

                                <input
                                    type="text"
                                    name="color"
                                    id="color"
                                    value="{{ old('color', $product->color) }}"
                                    placeholder="e.g. Black"
                                >
                            </div>

                            <div class="form-group">
                                <label for="warranty">
                                    Warranty / Guarantee
                                </label>

                                <input
                                    type="text"
                                    name="warranty"
                                    id="warranty"
                                    value="{{ old('warranty', $product->warranty) }}"
                                    placeholder="e.g. 1 Year Official Warranty"
                                >
                            </div>

                            <div class="form-group">
                                <label for="return_policy">
                                    Return Policy
                                </label>

                                <input
                                    type="text"
                                    name="return_policy"
                                    id="return_policy"
                                    value="{{ old('return_policy', $product->return_policy) }}"
                                    placeholder="e.g. 7 Days Replacement"
                                >
                            </div>

                            <div class="form-group">
                                <label for="weight">Weight</label>

                                <input
                                    type="text"
                                    name="weight"
                                    id="weight"
                                    value="{{ old('weight', $product->weight) }}"
                                    placeholder="e.g. 200g"
                                >
                            </div>

                            <div class="form-group">
                                <label for="dimensions">Dimensions</label>

                                <input
                                    type="text"
                                    name="dimensions"
                                    id="dimensions"
                                    value="{{ old('dimensions', $product->dimensions) }}"
                                    placeholder="e.g. 15 × 10 × 5 cm"
                                >
                            </div>

                            <div class="form-group">
                                <label for="material">Material</label>

                                <input
                                    type="text"
                                    name="material"
                                    id="material"
                                    value="{{ old('material', $product->material) }}"
                                    placeholder="e.g. Plastic, Metal"
                                >
                            </div>

                            <div class="form-group">
                                <label for="country_of_origin">
                                    Country of Origin
                                </label>

                                <input
                                    type="text"
                                    name="country_of_origin"
                                    id="country_of_origin"
                                    value="{{ old('country_of_origin', $product->country_of_origin) }}"
                                    placeholder="e.g. China"
                                >
                            </div>

                            <div class="form-group">
                                <label for="operating_system">
                                    Operating System
                                </label>

                                <input
                                    type="text"
                                    name="operating_system"
                                    id="operating_system"
                                    value="{{ old('operating_system', $product->operating_system) }}"
                                    placeholder="e.g. Android, iOS"
                                >
                            </div>

                            <div class="form-group">
                                <label for="connectivity">
                                    Connectivity
                                </label>

                                <input
                                    type="text"
                                    name="connectivity"
                                    id="connectivity"
                                    value="{{ old('connectivity', $product->connectivity) }}"
                                    placeholder="e.g. Bluetooth, Wi-Fi"
                                >
                            </div>

                        </div>

                    </div>

                    <div
                        id="electronicSpecifications"
                        class="specification-content"
                    >

                        <div class="product-form-grid">

                            <div class="form-group">
                                <label for="battery_capacity">
                                    Battery Capacity
                                </label>

                                <input
                                    type="text"
                                    name="battery_capacity"
                                    id="battery_capacity"
                                    value="{{ old('battery_capacity', $product->battery_capacity) }}"
                                    placeholder="e.g. 5000mAh"
                                >
                            </div>

                            <div class="form-group">
                                <label for="charging_time">
                                    Charging Time
                                </label>

                                <input
                                    type="text"
                                    name="charging_time"
                                    id="charging_time"
                                    value="{{ old('charging_time', $product->charging_time) }}"
                                    placeholder="e.g. 2 Hours"
                                >
                            </div>

                            <div class="form-group">
                                <label for="bluetooth_version">
                                    Bluetooth Version
                                </label>

                                <input
                                    type="text"
                                    name="bluetooth_version"
                                    id="bluetooth_version"
                                    value="{{ old('bluetooth_version', $product->bluetooth_version) }}"
                                    placeholder="e.g. Bluetooth 5.3"
                                >
                            </div>

                            <div class="form-group">
                                <label for="power_source">
                                    Power Source
                                </label>

                                <input
                                    type="text"
                                    name="power_source"
                                    id="power_source"
                                    value="{{ old('power_source', $product->power_source) }}"
                                    placeholder="e.g. Rechargeable Battery"
                                >
                            </div>

                        </div>

                    </div>

                    <div
                        id="otherSpecifications"
                        class="specification-content"
                    >

                        <div class="form-group">
                            <label for="additional_specifications">
                                Additional Specifications
                            </label>

                            <textarea
                                name="additional_specifications"
                                id="additional_specifications"
                                placeholder="Write other specifications..."
                            >{{ old('additional_specifications', $product->additional_specifications) }}</textarea>
                        </div>

                    </div>

                    <div class="specification-info">

                        <i class="fa-solid fa-circle-info"></i>

                        <span>
                            Additional fields may be shown based on the selected category.
                        </span>

                    </div>

                </section>

                {{-- Additional Options --}}
                <section class="product-form-section">

                    <div class="product-section-title">

                        <span class="section-number">6</span>

                        <h3>Additional Options</h3>

                    </div>

                    <div class="product-form-grid product-grid-three">

                        <div class="form-group">
                            <label for="video_link">
                                Video Link
                            </label>

                            <input
                                type="url"
                                name="video_link"
                                id="video_link"
                                value="{{ old('video_link', $product->video_link) }}"
                                placeholder="e.g. https://youtube.com/..."
                            >
                        </div>

                        <div class="form-group">
                            <label for="user_manual">
                                User Manual (PDF)
                            </label>

                            <input
                                type="file"
                                name="user_manual"
                                id="user_manual"
                                accept=".pdf"
                            >

                            @if($product->user_manual)
                                <small class="product-form-note">
                                    Current manual: {{ basename($product->user_manual) }}
                                </small>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="product_highlight">
                                Product Highlight
                            </label>

                            <input
                                type="text"
                                name="product_highlight"
                                id="product_highlight"
                                value="{{ old('product_highlight', $product->product_highlight) }}"
                                placeholder="e.g. Best sound quality"
                            >
                        </div>

                    </div>

                </section>

            </div>

            {{-- Right Sidebar --}}
            <aside class="product-form-sidebar">

                {{-- Product Status --}}
                <section class="product-side-card status-side-card">

                    <div class="side-card-title">
                        <i class="fa-solid fa-sliders"></i>
                        <h3>Product Status</h3>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>

                        <select name="status" id="status">
                            <option
                                value="draft"
                                {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}
                            >
                                Draft
                            </option>

                            <option
                                value="published"
                                {{ old('status', $product->status) === 'published' ? 'selected' : '' }}
                            >
                                Published
                            </option>

                            <option
                                value="inactive"
                                {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}
                            >
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="product-toggle-row">

                        <div>
                            <strong>Featured Product</strong>
                            <small>Show in featured section</small>
                        </div>

                        <label class="switch">
                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                            >
                            <span class="switch-slider"></span>
                        </label>

                    </div>

                    <div class="product-publish-group">

                        <strong>Publish Product</strong>

                        <label>
                            <input
                                type="radio"
                                name="publish_type"
                                value="now"
                                {{ old('publish_type', $product->publish_type ?? 'now') === 'now' ? 'checked' : '' }}
                            >
                            Publish Now
                        </label>

                        <label>
                            <input
                                type="radio"
                                name="publish_type"
                                value="schedule"
                                {{ old('publish_type', $product->publish_type ?? 'now') === 'schedule' ? 'checked' : '' }}
                            >
                            Schedule
                        </label>

                    </div>

                    <div
                        class="form-group"
                        id="scheduleDateBox"
                        style="display: none;"
                    >
                        <label for="published_at">
                            Schedule Date
                        </label>

                        <input
                            type="datetime-local"
                            name="published_at"
                            id="published_at"
                            value="{{ old('published_at', optional($product->published_at)->format('Y-m-d\TH:i')) }}"
                        >
                    </div>

                    <div class="product-created-info">

                        <strong>Updated By</strong>

                        <span>
                            {{ auth('admin')->user()->full_name ?? 'Admin' }}
                        </span>

                    </div>

                </section>

                {{-- Category Quick Guide --}}
                <section class="product-side-card category-guide-card">

                    <div class="side-card-title">
                        <i class="fa-solid fa-layer-group"></i>
                        <h3>Category Quick Guide</h3>
                    </div>

                    <ul>
                        @forelse($categories as $category)
                            <li>
                                <i class="fa-solid fa-tag"></i>
                                {{ $category->name }}
                            </li>
                        @empty
                            <li>No categories found.</li>
                        @endforelse
                    </ul>

                </section>

                {{-- SEO Information --}}
                <section class="product-side-card seo-side-card">

                    <div class="side-card-title">
                        <i class="fa-solid fa-bullhorn"></i>
                        <h3>SEO Information</h3>
                    </div>

                    <div class="form-group">
                        <label for="seo_title">
                            SEO Title
                        </label>

                        <input
                            type="text"
                            name="seo_title"
                            id="seo_title"
                            value="{{ old('seo_title', $product->seo_title) }}"
                            placeholder="e.g. Best Wireless Headphones 2026"
                        >
                    </div>

                    <div class="form-group">
                        <label for="meta_description">
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            id="meta_description"
                            maxlength="160"
                            placeholder="Write meta description for SEO..."
                        >{{ old('meta_description', $product->meta_description) }}</textarea>

                        <div class="character-counter">
                            <span id="metaDescriptionCount">0</span>/160
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="slug">
                            URL Slug
                        </label>

                        <input
                            type="text"
                            name="slug"
                            id="slug"
                            value="{{ old('slug', $product->slug) }}"
                            placeholder="e.g. wireless-headphones"
                        >
                    </div>

                    <div class="form-group">
                        <label for="meta_keywords">
                            Meta Keywords
                        </label>

                        <input
                            type="text"
                            name="meta_keywords"
                            id="meta_keywords"
                            value="{{ old('meta_keywords', $product->meta_keywords) }}"
                            placeholder="e.g. headphones, wireless, bluetooth"
                        >
                    </div>

                </section>

            </aside>

        </div>

        {{-- Bottom Buttons --}}
        <div class="product-form-actions">

            <button
                type="submit"
                name="submit_action"
                value="publish"
                class="publish-product-btn"
            >
                <i class="fa-solid fa-upload"></i>
                Update & Publish Product
            </button>

            <button
                type="submit"
                name="submit_action"
                value="draft"
                class="draft-product-btn"
            >
                <i class="fa-regular fa-floppy-disk"></i>
                Update as Draft
            </button>

            <button
                type="reset"
                class="clear-product-btn"
                id="clearProductForm"
            >
                <i class="fa-solid fa-trash"></i>
                Reset Changes
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const productName = document.getElementById('name');
    const slug = document.getElementById('slug');

    const mainImageInput = document.getElementById('mainImageInput');
    const mainImagePreview = document.getElementById('mainImagePreview');

    const shortDescription = document.getElementById('short_description');
    const shortDescriptionCount = document.getElementById(
        'shortDescriptionCount'
    );

    const metaDescription = document.getElementById('meta_description');
    const metaDescriptionCount = document.getElementById(
        'metaDescriptionCount'
    );

    const descriptionEditor = document.getElementById(
        'descriptionEditor'
    );

    const descriptionInput = document.getElementById('description');
    const productForm = document.getElementById('productEditForm');

    /*
    |--------------------------------------------------------------------------
    | Automatic Slug
    |--------------------------------------------------------------------------
    */

    let slugEditedManually = false;

    slug.addEventListener('input', function () {
        slugEditedManually = true;
    });

    productName.addEventListener('input', function () {
        if (slugEditedManually) {
            return;
        }

        slug.value = productName.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    });

    /*
    |--------------------------------------------------------------------------
    | Main Image Preview
    |--------------------------------------------------------------------------
    */

    mainImageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            mainImagePreview.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            mainImagePreview.src = event.target.result;
            mainImagePreview.style.display = 'block';
        };

        reader.readAsDataURL(file);

    });

    /*
    |--------------------------------------------------------------------------
    | Gallery Image Preview
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.gallery-image-input')
        .forEach(function (input) {

            input.addEventListener('change', function () {

                const file = this.files[0];
                const preview = this.closest('.product-image-upload')
                    .querySelector('.gallery-preview');

                if (!file) {
                    preview.style.display = 'none';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(file);

            });

        });

    /*
    |--------------------------------------------------------------------------
    | Character Counters
    |--------------------------------------------------------------------------
    */

    function updateCounter(input, output) {
        output.textContent = input.value.length;
    }

    updateCounter(shortDescription, shortDescriptionCount);
    updateCounter(metaDescription, metaDescriptionCount);

    shortDescription.addEventListener('input', function () {
        updateCounter(shortDescription, shortDescriptionCount);
    });

    metaDescription.addEventListener('input', function () {
        updateCounter(metaDescription, metaDescriptionCount);
    });

    /*
    |--------------------------------------------------------------------------
    | Description Editor
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.description-toolbar button')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                document.execCommand(
                    button.dataset.command,
                    false,
                    null
                );

                descriptionEditor.focus();

            });

        });

    /*
    |--------------------------------------------------------------------------
    | Specification Tabs
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.specification-tab')
        .forEach(function (tab) {

            tab.addEventListener('click', function () {

                document.querySelectorAll('.specification-tab')
                    .forEach(function (item) {
                        item.classList.remove('active');
                    });

                document.querySelectorAll('.specification-content')
                    .forEach(function (content) {
                        content.classList.remove('active');
                    });

                tab.classList.add('active');

                document.getElementById(tab.dataset.target)
                    .classList.add('active');

            });

        });

    /*
    |--------------------------------------------------------------------------
    | Schedule Date
    |--------------------------------------------------------------------------
    */

    const selectedPublishType = document.querySelector(
        'input[name="publish_type"]:checked'
    );
    const initialScheduleDateBox = document.getElementById('scheduleDateBox');

    if (selectedPublishType && selectedPublishType.value === 'schedule') {
        initialScheduleDateBox.style.display = 'block';
    }

    document.querySelectorAll(
        'input[name="publish_type"]'
    ).forEach(function (radio) {

        radio.addEventListener('change', function () {

            const scheduleDateBox = document.getElementById(
                'scheduleDateBox'
            );

            scheduleDateBox.style.display =
                this.value === 'schedule' ? 'block' : 'none';

        });

    });

    /*
    |--------------------------------------------------------------------------
    | Before Submit
    |--------------------------------------------------------------------------
    */

    productForm.addEventListener('submit', function () {
        descriptionInput.value = descriptionEditor.innerHTML;
    });

});
</script>

@endpush