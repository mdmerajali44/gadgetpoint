document.addEventListener('DOMContentLoaded', function () {
    /*
    |--------------------------------------------------------------------------
    | Hero Slider
    |--------------------------------------------------------------------------
    */

    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const slider = document.querySelector('.slider');

    let currentSlide = 0;
    let sliderInterval = null;

    function showSlide(index) {
        if (slides.length === 0) {
            return;
        }

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle(
                'active',
                slideIndex === currentSlide
            );
        });

        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle(
                'active',
                dotIndex === currentSlide
            );
        });
    }

    function stopSlider() {
        if (!sliderInterval) {
            return;
        }

        clearInterval(sliderInterval);
        sliderInterval = null;
    }

    function startSlider() {
        if (slides.length < 2) {
            return;
        }

        stopSlider();

        sliderInterval = window.setInterval(function () {
            showSlide(currentSlide + 1);
        }, 8000);
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', function () {
            showSlide(index);
            startSlider();
        });
    });

    slider?.addEventListener('mouseenter', stopSlider);
    slider?.addEventListener('mouseleave', startSlider);

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopSlider();
        } else {
            startSlider();
        }
    });

    showSlide(0);
    startSlider();

    /*
    |--------------------------------------------------------------------------
    | Mobile Navigation
    |--------------------------------------------------------------------------
    */

    const menuToggle = document.getElementById('mobileMenuToggle');
    const navbar = document.getElementById('mainNavbar');
    const menuIcon = menuToggle?.querySelector('i');

    function closeMobileMenu() {
        if (!navbar) {
            return;
        }

        navbar.classList.remove('mobile-open');
        navbar.classList.remove('open');

        menuIcon?.classList.remove('fa-xmark');
        menuIcon?.classList.add('fa-bars');

        menuToggle?.setAttribute('aria-expanded', 'false');
    }

    menuToggle?.setAttribute('aria-expanded', 'false');

    menuToggle?.addEventListener('click', function () {
        if (!navbar) {
            return;
        }

        const isOpen = navbar.classList.toggle('mobile-open');

        menuIcon?.classList.toggle('fa-bars', !isOpen);
        menuIcon?.classList.toggle('fa-xmark', isOpen);

        menuToggle.setAttribute(
            'aria-expanded',
            String(isOpen)
        );
    });

    navbar?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMobileMenu);
    });

    document.addEventListener('click', function (event) {
        if (!navbar || !menuToggle) {
            return;
        }

        const clickedInsideNavbar = navbar.contains(event.target);
        const clickedMenuButton = menuToggle.contains(event.target);

        if (!clickedInsideNavbar && !clickedMenuButton) {
            closeMobileMenu();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 1100) {
            closeMobileMenu();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Login Modal
    |--------------------------------------------------------------------------
    */

    const openLoginModal = document.getElementById(
        'openLoginModal'
    );

    const closeLoginModal = document.getElementById(
        'closeLoginModal'
    );

    const loginModalOk = document.getElementById(
        'loginModalOk'
    );

    const loginModal = document.getElementById('loginModal');

    function showLoginModal() {
        if (!loginModal) {
            return;
        }

        loginModal.classList.add('active');
        loginModal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('modal-open');

        closeLoginModal?.focus();
    }

    function hideLoginModal() {
        if (!loginModal) {
            return;
        }

        loginModal.classList.remove('active');
        loginModal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('modal-open');

        openLoginModal?.focus();
    }

    openLoginModal?.addEventListener(
        'click',
        showLoginModal
    );

    closeLoginModal?.addEventListener(
        'click',
        hideLoginModal
    );

    loginModalOk?.addEventListener(
        'click',
        hideLoginModal
    );

    loginModal?.addEventListener('click', function (event) {
        if (event.target === loginModal) {
            hideLoginModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            loginModal?.classList.contains('active')
        ) {
            hideLoginModal();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Product Card Scroll Animation
    |--------------------------------------------------------------------------
    */

    const productCards = document.querySelectorAll(
        '.product-card'
    );

    if (
        'IntersectionObserver' in window &&
        productCards.length > 0
    ) {
        const observer = new IntersectionObserver(
            function (entries, currentObserver) {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add(
                        'product-card-visible'
                    );

                    currentObserver.unobserve(entry.target);
                });
            },
            {
                threshold: 0.12,
            }
        );

        productCards.forEach((card) => {
            card.classList.add('product-card-hidden');
            observer.observe(card);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Back To Top and Scroll Progress
    |--------------------------------------------------------------------------
    */

    let topButton = document.querySelector('.top-btn');

    if (!topButton) {
        topButton = document.createElement('button');

        topButton.type = 'button';
        topButton.className = 'top-btn';

        topButton.setAttribute(
            'aria-label',
            'Back to top'
        );

        topButton.innerHTML =
            '<i class="fa-solid fa-arrow-up"></i>';

        document.body.appendChild(topButton);
    }

    let progressBar = document.querySelector(
        '.progress-bar'
    );

    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.className = 'progress-bar';

        document.body.appendChild(progressBar);
    }

    function updateScrollElements() {
        const scrollTop =
            window.scrollY ||
            document.documentElement.scrollTop;

        const scrollableHeight =
            document.documentElement.scrollHeight -
            window.innerHeight;

        topButton.classList.toggle(
            'show',
            scrollTop > 400
        );

        const progressPercentage =
            scrollableHeight > 0
                ? (scrollTop / scrollableHeight) * 100
                : 0;

        progressBar.style.width =
            `${Math.min(progressPercentage, 100)}%`;
    }

    window.addEventListener(
        'scroll',
        updateScrollElements,
        {
            passive: true,
        }
    );

    window.addEventListener(
        'resize',
        updateScrollElements
    );

    topButton.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth',
        });
    });

    updateScrollElements();

    /*
    |--------------------------------------------------------------------------
    | Cart Count
    |--------------------------------------------------------------------------
    */

    const cartCount = document.querySelector(
        '.cart-count'
    );

    function getCartCount() {
        const value = Number(
            localStorage.getItem('cartCount') || 0
        );

        return Number.isFinite(value) && value >= 0
            ? value
            : 0;
    }

    function updateCartCount(count) {
        localStorage.setItem(
            'cartCount',
            String(count)
        );

        if (!cartCount) {
            return;
        }

        cartCount.textContent = count;

        cartCount.animate(
            [
                {
                    transform: 'scale(0.7)',
                },
                {
                    transform: 'scale(1.3)',
                },
                {
                    transform: 'scale(1)',
                },
            ],
            {
                duration: 300,
            }
        );
    }

    if (cartCount) {
        cartCount.textContent = getCartCount();
    }

    /*
    |--------------------------------------------------------------------------
    | Add To Cart
    |--------------------------------------------------------------------------
    | .cart-btn = Home and Shop product cards
    | .pd-cart-btn = Product details page
    */

    const addToCartButtons = document.querySelectorAll(
        '.cart-btn, .pd-cart-btn'
    );

    addToCartButtons.forEach((button) => {
        button.addEventListener('click', function () {
            if (this.disabled) {
                return;
            }

            const productId =
                this.dataset.productId || null;

            const currentCount = getCartCount();
            const newCount = currentCount + 1;

            updateCartCount(newCount);

            showToast(
                'Product added to cart.',
                'success'
            );

            console.log(
                'Added product ID:',
                productId
            );
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Toast Message
    |--------------------------------------------------------------------------
    */

    function showToast(message, type = 'success') {
        document.querySelector('.toast')?.remove();

        const toast = document.createElement('div');

        toast.className = `toast toast-${type}`;

        const iconClass =
            type === 'error'
                ? 'fa-circle-xmark'
                : 'fa-circle-check';

        toast.innerHTML = `
            <i class="fa-solid ${iconClass}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(toast);

        requestAnimationFrame(function () {
            toast.classList.add('show');
        });

        window.setTimeout(function () {
            toast.classList.remove('show');

            window.setTimeout(function () {
                toast.remove();
            }, 300);
        }, 2200);
    }
});



const addToCartButtons = document.querySelectorAll(
    '.cart-btn, .pd-cart-btn'
);

addToCartButtons.forEach((button) => {
    button.addEventListener('click', function () {
        if (this.disabled) {
            return;
        }

        const productId = this.dataset.productId;

        const currentCount = Number(
            localStorage.getItem('cartCount') || 0
        );

        const newCount = currentCount + 1;

        localStorage.setItem(
            'cartCount',
            String(newCount)
        );

        if (cartCount) {
            cartCount.textContent = newCount;
        }

        showToast('Product added to cart.');

        console.log('Added product ID:', productId);
    });
});