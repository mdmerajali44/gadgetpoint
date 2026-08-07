@extends('admin.layouts.app')

@section('title', 'Products')

@section('page-title', 'Product Management')

@section('content')

<style>
/* Product index responsive alignment fix */
.product-index-page,
.product-index-page * {
    box-sizing: border-box;
}

.product-index-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
}

.product-list-header,
.product-filter-box,
.product-list-card,
.product-stat-card {
    min-width: 0;
}

.product-stat-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.product-filter-form {
    display: grid !important;
    grid-template-columns: minmax(240px, 2fr) repeat(3, minmax(140px, 1fr)) auto auto;
    gap: 10px;
    align-items: center;
}

.product-search-group,
.product-filter-form select,
.product-filter-btn,
.product-reset-filter-btn {
    width: 100%;
    min-width: 0;
}

.product-table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto !important;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

.product-management-table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
}

.product-management-table th,
.product-management-table td {
    vertical-align: middle;
}

.product-management-table th:last-child,
.product-management-table td:last-child {
    width: 105px;
    min-width: 105px;
    text-align: center;
}

.product-action-group {
    display: flex !important;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-wrap: nowrap;
}

.product-action-group form {
    margin: 0;
}

.product-action-btn {
    flex: 0 0 auto;
}

@media (max-width: 1100px) {
    .product-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-filter-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-search-group {
        grid-column: 1 / -1;
    }
}

@media (max-width: 767px) {
    .product-index-page {
        padding: 0 !important;
    }

    .product-list-header {
        display: flex !important;
        flex-direction: column;
        align-items: stretch !important;
        gap: 14px;
    }

    .add-product-btn {
        width: 100%;
        justify-content: center;
    }

    .product-stat-grid,
    .product-filter-form {
        grid-template-columns: 1fr;
    }

    .product-search-group {
        grid-column: auto;
    }

    .product-list-title {
        padding-left: 16px;
        padding-right: 16px;
    }

    .product-table-responsive {
        border-radius: 0 0 10px 10px;
    }
}
</style>

<div class="product-index-page">

    {{-- Page Header --}}
    <div class="product-list-header">

        <div>
            <h2>Product Management</h2>
            <p>View, search and manage all products.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="add-product-btn">

            <i class="fa-solid fa-plus"></i>
            <span>Add New Product</span>

        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics --}}
    <section class="product-stat-grid">

        <div class="product-stat-card">
            <div class="product-stat-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div>
                <span>Total Products</span>
                <h3>{{ $products->total() }}</h3>
            </div>
        </div>

        <div class="product-stat-card">
            <div class="product-stat-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div>
                <span>Published</span>
                <h3>{{ $publishedCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="product-stat-card">
            <div class="product-stat-icon">
                <i class="fa-solid fa-file-pen"></i>
            </div>

            <div>
                <span>Draft Products</span>
                <h3>{{ $draftCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="product-stat-card">
            <div class="product-stat-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div>
                <span>Low Stock</span>
                <h3>{{ $lowStockCount ?? 0 }}</h3>
            </div>
        </div>

    </section>

    {{-- Search and Filters --}}
    <section class="product-filter-box">

        <form action="{{ route('admin.products.index') }}"
              method="GET"
              class="product-filter-form">

            <div class="product-search-group">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by product name, SKU or brand..."
                >

            </div>

            <select name="category_id">

                <option value="">All Categories</option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>

            <select name="status">

                <option value="">All Status</option>

                <option
                    value="published"
                    {{ request('status') === 'published' ? 'selected' : '' }}
                >
                    Published
                </option>

                <option
                    value="draft"
                    {{ request('status') === 'draft' ? 'selected' : '' }}
                >
                    Draft
                </option>

                <option
                    value="inactive"
                    {{ request('status') === 'inactive' ? 'selected' : '' }}
                >
                    Inactive
                </option>

            </select>

            <select name="stock">

                <option value="">All Stock</option>

                <option
                    value="in_stock"
                    {{ request('stock') === 'in_stock' ? 'selected' : '' }}
                >
                    In Stock
                </option>

                <option
                    value="low_stock"
                    {{ request('stock') === 'low_stock' ? 'selected' : '' }}
                >
                    Low Stock
                </option>

                <option
                    value="out_of_stock"
                    {{ request('stock') === 'out_of_stock' ? 'selected' : '' }}
                >
                    Out of Stock
                </option>

            </select>

            <button type="submit" class="product-filter-btn">

                <i class="fa-solid fa-filter"></i>
                Filter

            </button>

            <a href="{{ route('admin.products.index') }}"
               class="product-reset-filter-btn">

                <i class="fa-solid fa-rotate-left"></i>
                Reset

            </a>

        </form>

    </section>

    {{-- Product Table --}}
    <section class="product-list-card">

        <div class="product-list-title">

            <div>
                <h3>All Products</h3>
                <p>{{ $products->total() }} products found</p>
            </div>

        </div>

        <div class="product-table-responsive">

            <table class="product-management-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            {{-- Product --}}
                            <td>

                                <div class="product-info-cell">

                                    <div class="product-thumbnail">

                                        @if($product->image)

                                            <img
                                                src="{{ asset($product->image) }}"
                                                alt="{{ $product->name }}"
                                            >

                                        @else

                                            <div class="product-no-image">
                                                <i class="fa-regular fa-image"></i>
                                            </div>

                                        @endif

                                    </div>

                                    <div class="product-info-text">

                                        <strong>
                                            {{ $product->name }}
                                        </strong>

                                        <span>
                                            {{ $product->brand_name ?? 'No Brand' }}
                                        </span>

                                    </div>

                                </div>

                            </td>

                            {{-- SKU --}}
                            <td>
                                <span class="product-sku">
                                    {{ $product->sku }}
                                </span>
                            </td>

                            {{-- Category --}}
                            <td>
                                <span class="product-category-badge">
                                    {{ $product->category->name ?? 'No Category' }}
                                </span>
                            </td>

                            {{-- Price --}}
                            <td>

                                <div class="product-price-cell">

                                    @if($product->sale_price)

                                        <strong>
                                            ৳{{ number_format($product->sale_price, 2) }}
                                        </strong>

                                        <del>
                                            ৳{{ number_format($product->regular_price, 2) }}
                                        </del>

                                    @else

                                        <strong>
                                            ৳{{ number_format($product->regular_price, 2) }}
                                        </strong>

                                    @endif

                                </div>

                            </td>

                            {{-- Stock --}}
                            <td>

                                @if($product->stock_quantity <= 0)

                                    <span class="stock-badge stock-out">
                                        Out of Stock
                                    </span>

                                @elseif(
                                    $product->stock_quantity <=
                                    $product->low_stock_quantity
                                )

                                    <span class="stock-badge stock-low">
                                        Low: {{ $product->stock_quantity }}
                                    </span>

                                @else

                                    <span class="stock-badge stock-available">
                                        {{ $product->stock_quantity }} Available
                                    </span>

                                @endif

                            </td>

                            {{-- Status --}}
                            <td>

                                @if($product->status === 'published')

                                    <span class="product-status-badge status-published">
                                        Published
                                    </span>

                                @elseif($product->status === 'draft')

                                    <span class="product-status-badge status-draft">
                                        Draft
                                    </span>

                                @else

                                    <span class="product-status-badge status-inactive">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            {{-- Featured --}}
                            <td>

                                @if($product->is_featured)

                                    <span class="featured-product-badge">
                                        <i class="fa-solid fa-star"></i>
                                        Yes
                                    </span>

                                @else

                                    <span class="not-featured-product">
                                        No
                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="product-action-group">

                                    {{-- View --}}
                                        <a
                                            href="{{ route('admin.products.show', $product->id) }}"
                                            class="product-action-btn product-view-btn"
                                            title="View Product"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.products.edit', $product->id) }}"
                                        class="product-action-btn product-edit-btn"
                                        title="Edit Product"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        class="product-delete-form"
                                        onsubmit="return confirmProductDelete(@js($product->name));"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="product-action-btn product-delete-btn"
                                            title="Delete Product"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="empty-product-list">

                                    <i class="fa-solid fa-box-open"></i>

                                    <h3>No Product Found</h3>

                                    <p>
                                        No products match your current search or filter.
                                    </p>

                                    <a href="{{ route('admin.products.create') }}"
                                       class="add-product-btn">

                                        <i class="fa-solid fa-plus"></i>
                                        Add First Product

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($products->hasPages())

            <div class="product-pagination">

                {{ $products->withQueryString()->links() }}

            </div>

        @endif

    </section>

</div>

@endsection

@push('scripts')

<script>
    function confirmProductDelete(productName) {
        return confirm(
            'Are you sure you want to delete "' +
            productName +
            '"?\n\nThis action cannot be undone.'
        );
    }
</script>

@endpush