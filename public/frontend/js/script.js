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

    const loginModal = document.getElementById('loginModal');
    const authTabs = loginModal?.querySelectorAll('[data-auth-tab]') || [];
    const authPanels = loginModal?.querySelectorAll('[data-auth-panel]') || [];

    function selectAuthPanel(panelName) {
        authTabs.forEach((tab) => {
            const isActive = tab.dataset.authTab === panelName;
            tab.classList.toggle('active', isActive);
            tab.setAttribute('aria-selected', String(isActive));
        });

        authPanels.forEach((panel) => {
            panel.classList.toggle(
                'active',
                panel.dataset.authPanel === panelName
            );
        });
    }

    function showLoginModal() {
        if (!loginModal) {
            return;
        }

        loginModal.classList.add('active');
        loginModal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('modal-open');

        const defaultPanel = loginModal.dataset.defaultPanel || 'login';
        selectAuthPanel(defaultPanel);
        loginModal.querySelector('.auth-form.active input')?.focus();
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

    authTabs.forEach((tab) => {
        tab.addEventListener('click', function () {
            selectAuthPanel(tab.dataset.authTab);
        });
    });

    loginModal?.querySelectorAll('[data-auth-switch]').forEach((button) => {
        button.addEventListener('click', function () {
            selectAuthPanel(button.dataset.authSwitch);
        });
    });

    loginModal?.querySelectorAll('.toggle-password').forEach((button) => {
        button.addEventListener('click', function () {
            const input = button.parentElement?.querySelector('input');
            const icon = button.querySelector('i');

            if (!input) return;

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            icon?.classList.toggle('fa-eye', !showPassword);
            icon?.classList.toggle('fa-eye-slash', showPassword);
            button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        });
    });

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

    if (loginModal?.dataset.autoOpen === 'true') {
        showLoginModal();
    } else {
        selectAuthPanel(loginModal?.dataset.defaultPanel || 'login');
    }

    /*
    |--------------------------------------------------------------------------
    | Add To Cart Without Page Reload
    |--------------------------------------------------------------------------
    */

    const addToCartForms = document.querySelectorAll(
        'form[action*="/cart/add/"]'
    );

    function showCartToast(message, type = 'success') {
        document.querySelector('.cart-ajax-toast')?.remove();

        const toast = document.createElement('div');
        toast.className = `cart-ajax-toast ${type}`;
        toast.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}"></i><span></span>`;
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);

        requestAnimationFrame(() => toast.classList.add('show'));
        window.setTimeout(() => {
            toast.classList.remove('show');
            window.setTimeout(() => toast.remove(), 250);
        }, 2200);
    }

    addToCartForms.forEach((form) => {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const submitButton = form.querySelector('[type="submit"]');
            if (!submitButton || submitButton.disabled || form.dataset.submitting === 'true') return;

            form.dataset.submitting = 'true';
            submitButton.classList.add('is-loading');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const result = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(result.message || 'Could not add this product to cart.');
                }

                const cartBadge = document.querySelector('.cart-count');
                if (cartBadge) {
                    cartBadge.textContent = result.cart_count;
                    cartBadge.hidden = false;
                }

                showCartToast(result.message || 'Product added to cart successfully.');
            } catch (error) {
                showCartToast(error.message, 'error');
            } finally {
                form.dataset.submitting = 'false';
                submitButton.classList.remove('is-loading');
            }
        });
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
