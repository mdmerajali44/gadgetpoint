<header class="header">
    <div class="header-container">

        <a href="{{ route('home') }}" class="logo">
            Electro<span>Shop</span>
        </a>

        <button
            type="button"
            class="mobile-menu-toggle"
            id="mobileMenuToggle"
            aria-label="Open navigation menu"
        >
            <i class="fa-solid fa-bars"></i>
        </button>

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

            <a href="{{ route('home') }}#categories">Categories</a>
            <a href="{{ route('home') }}#featured-products">Offers</a>
            <a href="#footer">Contact</a>
        </nav>

        <div class="header-right">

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

            <div class="header-icons">
                <a href="#" class="wishlist-link" aria-label="Wishlist">
                    <i class="fa-regular fa-heart"></i>
                </a>

                <a
                    href="{{ route('cart.index') }}"
                    class="cart"
                    aria-label="Cart"
                >
                    <i class="fa-solid fa-cart-shopping"></i>

                    <span class="cart-count">
                        {{ collect(session('cart', []))->sum('quantity') }}
                    </span>
                </a>

                <button
                    type="button"
                    class="login-btn"
                    id="openLoginModal"
                >
                    <i class="fa-regular fa-user"></i>
                    <span>Login</span>
                </button>
            </div>

        </div>

    </div>
</header>
