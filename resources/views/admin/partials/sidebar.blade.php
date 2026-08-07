<aside class="sidebar index-sidebar">

    <div class="profile index-profile">

        <img
            src="{{ auth('admin')->user()->profile_image
                ? asset('uploads/admin/' . auth('admin')->user()->profile_image)
                : asset('images/logo.jpg') }}"
            alt="Profile"
        >

        <h2>
            {{ auth('admin')->user()->full_name ?? 'Admin User' }}
        </h2>

        <p>
            {{ auth('admin')->user()->email ?? 'admin@example.com' }}
        </p>

    </div>

    <ul>

        <!-- Dashboard -->
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-house"></i>
                <span>Home</span>
            </a>
        </li>

        <!-- Super Admin Menu -->
        @if(auth('admin')->user()->role === 'Super Admin')
            <li class="{{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                <a href="{{ route('admin.admins.index') }}">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Admin Management</span>
                </a>
            </li>
        @endif

        <!-- Category: All Admins Can View -->
        <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <a href="{{ route('admin.categories.index') }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Category</span>
            </a>
        </li>
        
        @if(
            auth('admin')->check() &&
            in_array(
                auth('admin')->user()->role,
                ['Admin', 'Super Admin']
            )
        )
            <li class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <a href="{{ route('admin.products.index') }}">
                    <i class="fa-solid fa-box"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <a href="{{ route('admin.orders.index') }}">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Orders</span>
                </a>
            </li>

        @endif
        

        <!-- Messages -->
        <li>
            <a href="#">
                <i class="fa-regular fa-envelope"></i>
                <span>Messages</span>
            </a>
        </li>

        <!-- Notification -->
        <li>
            <a href="#">
                <i class="fa-solid fa-bell"></i>
                <span>Notification</span>
            </a>
        </li>

        <!-- Profile -->
        <li class="{{ request()->routeIs('admin.adminprofile') ? 'active' : '' }}">
            <a href="{{ route('admin.adminprofile') }}">
                <i class="fa-solid fa-user"></i>
                <span>Profile</span>
            </a>
        </li>

        <!-- Logout -->
        <li class="logout-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">
                    Logout
                </button>
            </form>
        </li>

    </ul>

</aside>