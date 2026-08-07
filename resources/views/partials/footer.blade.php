<footer class="footer" id="footer">
    <div class="footer-container">

        <div class="footer-brand">
            <a href="{{ route('home') }}" class="footer-logo">
                Electro<span>Shop</span>
            </a>

            <p class="brand-text">
                Quality electronics, trusted service and convenient shopping
                in one place.
            </p>

            <div class="social-icons">
                <a href="#" aria-label="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>

                <a href="#" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#" aria-label="TikTok">
                    <i class="fa-brands fa-tiktok"></i>
                </a>

                <a href="#" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#" aria-label="X">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
            </div>

            <div class="language-dropdown">
                <i class="fa-solid fa-globe"></i>

                <select aria-label="Select language">
                    <option value="en">English</option>
                    <option value="bn">Bengali</option>
                </select>

                <i class="fa-solid fa-chevron-down arrow"></i>
            </div>
        </div>

        <div class="footer-col">
            <h4>SHOP</h4>

            <ul>
                <li>
                    <a href="{{ route('products.index') }}">All Products</a>
                </li>
                <li>
                    <a href="{{ route('home') }}#categories">Categories</a>
                </li>
                <li>
                    <a href="{{ route('home') }}#featured-products">
                        Featured Products
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#featured-products">Offers</a>
                </li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>CUSTOMER CARE</h4>

            <ul>
                <li><a href="#">Delivery Information</a></li>
                <li><a href="#">Return Policy</a></li>
                <li><a href="#">Warranty</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>CONTACT</h4>

            <ul class="footer-contact-list">
                <li>
                    <i class="fa-solid fa-location-dot"></i>
                    Bangladesh
                </li>

                <li>
                    <i class="fa-solid fa-phone"></i>
                    +880 1XXX-XXXXXX
                </li>

                <li>
                    <i class="fa-solid fa-envelope"></i>
                    support@electroshop.com
                </li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} ElectroShop. All rights reserved.
        </p>
    </div>
</footer>
