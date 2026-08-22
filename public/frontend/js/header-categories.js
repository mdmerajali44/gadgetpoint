document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const viewport = document.getElementById(
        'headerCategoryViewport'
    );

    const previousButton = document.querySelector(
        '.header-category-prev'
    );

    const nextButton = document.querySelector(
        '.header-category-next'
    );

    if (!viewport) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Arrow Status
    |--------------------------------------------------------------------------
    */

    function updateArrows() {
        const maxScroll = Math.max(
            0,
            viewport.scrollWidth - viewport.clientWidth
        );

        if (previousButton) {
            previousButton.disabled =
                viewport.scrollLeft <= 2;
        }

        if (nextButton) {
            nextButton.disabled =
                viewport.scrollLeft >= maxScroll - 2;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Move Categories
    |--------------------------------------------------------------------------
    */

    function moveCategories(direction) {
        viewport.scrollBy({
            left: direction * viewport.clientWidth,
            behavior: 'smooth',
        });
    }

    previousButton?.addEventListener(
        'click',
        function () {
            moveCategories(-1);
        }
    );

    nextButton?.addEventListener(
        'click',
        function () {
            moveCategories(1);
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Child Category Position
    |--------------------------------------------------------------------------
    */

    function positionSubmenu(categoryItem) {
        const submenu = categoryItem.querySelector(
            '.header-category-submenu'
        );

        if (!submenu) {
            return;
        }

        const itemRect =
            categoryItem.getBoundingClientRect();

        const submenuWidth = 210;

        let leftPosition = itemRect.left;

        /*
         * Dropdown screen-এর ডান পাশে চলে যাওয়া বন্ধ করবে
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
         * শুধু position দেওয়া হচ্ছে।
         * display JavaScript দিয়ে পরিবর্তন করা হচ্ছে না।
         */
        submenu.style.left =
            `${leftPosition}px`;

        submenu.style.top =
            `${itemRect.bottom}px`;

        submenu.style.removeProperty(
            'display'
        );

        submenu.style.removeProperty(
            'visibility'
        );
    }

    document
        .querySelectorAll('.header-category-item')
        .forEach(function (categoryItem) {
            categoryItem.addEventListener(
                'mouseenter',
                function () {
                    positionSubmenu(categoryItem);
                }
            );

            categoryItem.addEventListener(
                'focusin',
                function () {
                    positionSubmenu(categoryItem);
                }
            );

            categoryItem.addEventListener(
                'mouseleave',
                function () {
                    const submenu =
                        categoryItem.querySelector(
                            '.header-category-submenu'
                        );

                    if (!submenu) {
                        return;
                    }

                    submenu.style.removeProperty(
                        'display'
                    );

                    submenu.style.removeProperty(
                        'visibility'
                    );
                }
            );
        });

    viewport.addEventListener(
        'scroll',
        updateArrows,
        {
            passive: true,
        }
    );

    window.addEventListener(
        'resize',
        updateArrows
    );

    updateArrows();
});