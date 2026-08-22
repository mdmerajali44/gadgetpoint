@php
    $headerCart = session()->get('cart', []);

   $headerCartCount = collect($headerCart)
    ->filter(function ($item) {
        return is_array($item)
            && isset($item['product_id']);
    })
    ->count();

    $headerCategories = \App\Models\Category::query()
        ->whereNull('parent_id')
        ->where('status', true)
        ->with([
            'children' => function ($query) {
                $query->where('status', true)
                    ->orderBy('sort_order')
                    ->orderBy('name');
            },
        ])
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();
    

        $headerCategories = \App\Models\Category::query()
            ->whereNull('parent_id')
            ->where('status', true)
            ->with([
                'children' => function ($query) {
                    $query->where('status', true)
                        ->orderBy('sort_order')
                        ->orderBy('name');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
@endphp     

<header class="header">
    <div class="header-container">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="logo">
            Gadget<span>Point</span>
        </a>

        {{-- Mobile Menu Button --}}
        <button
            type="button"
            class="mobile-menu-toggle"
            id="mobileMenuToggle"
            aria-label="Open navigation menu"
        >
            <i class="fa-solid fa-bars"></i>
        </button>

        {{-- Navigation --}}
        <nav class="navbar" id="mainNavbar">

            <a
                href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'active' : '' }}"
            >
                Home
            </a>

            <a
                href="{{ route('products.index') }}"
                class="{{ request()->routeIs('products.*') ? 'active' : '' }}"
            >
                Shop
            </a>

            <a href="{{ route('home') }}#categories">
                Categories
            </a>

            <a href="{{ route('home') }}#featured-products">
                Offers
            </a>

            <a href="#footer">
                Contact
            </a>

        </nav>

        {{-- Header Right --}}
        <div class="header-right">

            {{-- Search --}}
            <form
                action="{{ route('products.index') }}"
                method="GET"
                class="search-box"
            >
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search Products..."
                    aria-label="Search products"
                >

                <button type="submit" aria-label="Search">
                    <i class="fa-solid fa-search"></i>
                </button>
            </form>

            {{-- Header Icons --}}
            <div class="header-icons">

                {{-- Wishlist --}}
                <a
                    href="#"
                    class="wishlist-link"
                    aria-label="Wishlist"
                >
                    <i class="fa-regular fa-heart"></i>
                </a>

                {{-- Cart --}}
                <a
                    href="{{ route('cart.index') }}"
                    class="cart"
                    aria-label="Cart"
                >
                    <i class="fa-solid fa-cart-shopping"></i>

                    <span class="cart-count" @if($headerCartCount < 1) hidden @endif>
                        {{ $headerCartCount }}
                    </span>
                </a>

                @auth
                    <div class="customer-account">
                        <span class="customer-name" title="{{ auth()->user()->name }}">
                            <i class="fa-regular fa-user"></i>
                            <span>{{ Str::limit(auth()->user()->name, 12) }}</span>
                        </span>
                        <form action="{{ route('customer.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="customer-logout" title="Logout" aria-label="Logout">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <button type="button" class="login-btn" id="openLoginModal">
                        <i class="fa-regular fa-user"></i>
                        <span>Login</span>
                    </button>
                @endauth

            </div>

        </div>

    </div>
</header>



<nav class="header-category-nav" aria-label="Product categories">
    <div class="header-category-container">
        <button
            type="button"
            class="header-category-arrow header-category-prev"
            aria-label="Show previous categories"
            disabled
        >
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="header-category-viewport" id="headerCategoryViewport">
            <ul class="header-category-track">
                @foreach($headerCategories as $headerCategory)
                    <li class="header-category-item">
                        <a
                            href="{{ route('products.index', ['category' => $headerCategory->slug]) }}"
                            class="header-category-link"
                        >
                            <span>{{ $headerCategory->name }}</span>

                            @if($headerCategory->children->isNotEmpty())
                                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                            @endif
                        </a>

                        @if($headerCategory->children->isNotEmpty())
                            <ul class="header-category-submenu">
                                @foreach($headerCategory->children as $childCategory)
                                    <li>
                                        <a href="{{ route('products.index', ['category' => $childCategory->slug]) }}">
                                            {{ $childCategory->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <button
            type="button"
            class="header-category-arrow header-category-next"
            aria-label="Show next categories"
        >
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const categoryItems = document.querySelectorAll(
        '.header-category-item'
    );

    categoryItems.forEach(function (categoryItem) {
        const submenu = categoryItem.querySelector(
            '.header-category-submenu'
        );

        if (!submenu) {
            return;
        }

        function setSubmenuPosition() {
            /*
             * Link-এর position নেওয়া হবে, পুরো item-এর নয়
             */
            const categoryLink = categoryItem.querySelector(
                '.header-category-link'
            );

            if (!categoryLink) {
                return;
            }

            const linkRect =
                categoryLink.getBoundingClientRect();

            const submenuWidth =
                submenu.offsetWidth || 210;

            let leftPosition = linkRect.left;

            /*
             * Parent Category-এর সঙ্গে left align
             */
            if (
                leftPosition + submenuWidth >
                window.innerWidth - 8
            ) {
                leftPosition =
                    window.innerWidth -
                    submenuWidth -
                    8;
            }

            if (leftPosition < 8) {
                leftPosition = 8;
            }

            /*
             * অন্য CSS/JS যেন position পরিবর্তন করতে না পারে
             */
            submenu.style.setProperty(
                'position',
                'fixed',
                'important'
            );

            submenu.style.setProperty(
                'left',
                leftPosition + 'px',
                'important'
            );

            submenu.style.setProperty(
                'top',
                linkRect.bottom + 'px',
                'important'
            );

            submenu.style.setProperty(
                'right',
                'auto',
                'important'
            );

            submenu.style.setProperty(
                'bottom',
                'auto',
                'important'
            );
        }

        categoryItem.addEventListener(
            'mouseenter',
            function () {
                requestAnimationFrame(
                    setSubmenuPosition
                );
            }
        );

        categoryItem.addEventListener(
            'mousemove',
            setSubmenuPosition
        );

        categoryItem.addEventListener(
            'focusin',
            setSubmenuPosition
        );
    });
});
</script>