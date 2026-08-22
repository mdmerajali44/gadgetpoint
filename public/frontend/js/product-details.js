document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Product Gallery
    |--------------------------------------------------------------------------
    */

    const mainImageContainer = document.querySelector(
        '.pd-main-image'
    );

    const mainImage = document.getElementById(
        'pdBigImage'
    );

    const thumbnailButtons = document.querySelectorAll(
        '.pd-thumb-button'
    );

    /*
    |--------------------------------------------------------------------------
    | Mobile Zoom State
    |--------------------------------------------------------------------------
    */

    let mobileScale = 1;

    let translateX = 0;
    let translateY = 0;

    let startTranslateX = 0;
    let startTranslateY = 0;

    let pinchStartDistance = 0;
    let pinchStartScale = 1;

    let dragStartX = 0;
    let dragStartY = 0;

    let lastTapTime = 0;

    const MIN_SCALE = 1;
    const MAX_SCALE = 3;


    /*
    |--------------------------------------------------------------------------
    | Apply Mobile Transform
    |--------------------------------------------------------------------------
    */

    function applyMobileTransform() {

        if (!mainImage) {
            return;
        }

        mainImage.style.transform =
            `translate3d(
                ${translateX}px,
                ${translateY}px,
                0
            ) scale(${mobileScale})`;
    }


    /*
    |--------------------------------------------------------------------------
    | Reset Mobile Zoom
    |--------------------------------------------------------------------------
    */

    function resetMobileZoom() {

        if (!mainImageContainer || !mainImage) {
            return;
        }

        mobileScale = 1;

        translateX = 0;
        translateY = 0;

        pinchStartDistance = 0;

        mainImageContainer.classList.remove(
            'is-zooming'
        );

        mainImage.style.transition =
            'transform 0.2s ease';

        mainImage.style.transformOrigin =
            'center center';

        /*
        | Desktop zoom is CSS-driven. Remove the inline mobile
        | transform so the desktop is-zooming rule can apply.
        */
        if (window.innerWidth > 767) {
            mainImage.style.transition = '';
            mainImage.style.transform = '';

            return;
        }

        applyMobileTransform();
    }


    /*
    |--------------------------------------------------------------------------
    | Touch Distance
    |--------------------------------------------------------------------------
    */

    function getTouchDistance(touch1, touch2) {

        const x =
            touch2.clientX -
            touch1.clientX;

        const y =
            touch2.clientY -
            touch1.clientY;

        return Math.sqrt(
            (x * x) +
            (y * y)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Limit Mobile Pan
    |--------------------------------------------------------------------------
    */

    function limitMobilePan() {

        if (
            !mainImageContainer ||
            mobileScale <= 1
        ) {
            translateX = 0;
            translateY = 0;

            return;
        }

        const rect =
            mainImageContainer
                .getBoundingClientRect();

        const maxX =
            (
                rect.width *
                (mobileScale - 1)
            ) / 2;

        const maxY =
            (
                rect.height *
                (mobileScale - 1)
            ) / 2;

        translateX = Math.max(
            -maxX,
            Math.min(
                maxX,
                translateX
            )
        );

        translateY = Math.max(
            -maxY,
            Math.min(
                maxY,
                translateY
            )
        );
    }


    if (mainImageContainer && mainImage) {

        /*
        |--------------------------------------------------------------------------
        | Thumbnail Change
        |--------------------------------------------------------------------------
        */

        thumbnailButtons.forEach(
            (button, index) => {

                const thumbnailImage =
                    button.querySelector('img');

                if (!thumbnailImage) {
                    return;
                }

                if (
                    thumbnailImage.classList.contains(
                        'pd-active'
                    ) ||
                    index === 0
                ) {
                    button.classList.add(
                        'pd-thumb-active'
                    );
                }

                button.addEventListener(
                    'click',
                    function () {

                        /*
                        | Reset all zoom
                        */

                        resetMobileZoom();

                        mainImageContainer.classList.remove(
                            'is-zooming'
                        );

                        mainImage.style.transformOrigin =
                            'center center';

                        /*
                        | Change image
                        */

                        mainImage.src =
                            thumbnailImage.src;

                        mainImage.alt =
                            thumbnailImage.alt;

                        /*
                        | Active thumbnail
                        */

                        thumbnailButtons.forEach(
                            (currentButton) => {

                                currentButton
                                    .classList.remove(
                                        'pd-thumb-active'
                                    );

                                currentButton
                                    .querySelector('img')
                                    ?.classList.remove(
                                        'pd-active'
                                    );
                            }
                        );

                        button.classList.add(
                            'pd-thumb-active'
                        );

                        thumbnailImage.classList.add(
                            'pd-active'
                        );
                    }
                );
            }
        );


        /*
        |--------------------------------------------------------------------------
        | Desktop Mouse Zoom
        |--------------------------------------------------------------------------
        */

        mainImageContainer.addEventListener(
            'mouseenter',
            function () {

                if (window.innerWidth <= 767) {
                    return;
                }

                mainImage.style.transition = '';
                mainImage.style.transform = '';

                mainImageContainer.classList.add(
                    'is-zooming'
                );
            }
        );


        mainImageContainer.addEventListener(
            'mousemove',
            function (event) {

                if (window.innerWidth <= 767) {
                    return;
                }

                const rect =
                    mainImageContainer
                        .getBoundingClientRect();

                const mouseX =
                    event.clientX -
                    rect.left;

                const mouseY =
                    event.clientY -
                    rect.top;

                const positionX =
                    (
                        mouseX /
                        rect.width
                    ) * 100;

                const positionY =
                    (
                        mouseY /
                        rect.height
                    ) * 100;

                mainImage.style.transformOrigin =
                    `${positionX}% ${positionY}%`;
            }
        );


        mainImageContainer.addEventListener(
            'mouseleave',
            function () {

                if (window.innerWidth <= 767) {
                    return;
                }

                mainImageContainer.classList.remove(
                    'is-zooming'
                );

                mainImage.style.transformOrigin =
                    'center center';
            }
        );


        /*
        |--------------------------------------------------------------------------
        | Mobile Touch Start
        |--------------------------------------------------------------------------
        */

        mainImageContainer.addEventListener(
            'touchstart',
            function (event) {

                if (window.innerWidth > 767) {
                    return;
                }

                /*
                | Pinch Start
                */

                if (event.touches.length === 2) {

                    event.preventDefault();

                    mainImageContainer.classList.add(
                        'is-zooming'
                    );

                    mainImage.style.transition =
                        'none';

                    pinchStartDistance =
                        getTouchDistance(
                            event.touches[0],
                            event.touches[1]
                        );

                    pinchStartScale =
                        mobileScale;

                    return;
                }


                /*
                | One Finger
                */

                if (event.touches.length === 1) {

                    const touch =
                        event.touches[0];

                    dragStartX =
                        touch.clientX;

                    dragStartY =
                        touch.clientY;

                    startTranslateX =
                        translateX;

                    startTranslateY =
                        translateY;


                    /*
                    | Double Tap Zoom
                    */

                    const currentTime =
                        Date.now();

                    const tapDifference =
                        currentTime -
                        lastTapTime;

                    if (
                        tapDifference > 0 &&
                        tapDifference < 300
                    ) {

                        event.preventDefault();

                        if (mobileScale > 1) {

                            resetMobileZoom();

                        } else {

                            mobileScale = 2;

                            translateX = 0;
                            translateY = 0;

                            mainImage.style.transition =
                                'transform 0.2s ease';

                            mainImageContainer.classList.add(
                                'is-zooming'
                            );

                            applyMobileTransform();
                        }

                        lastTapTime = 0;

                    } else {

                        lastTapTime =
                            currentTime;
                    }
                }
            },
            {
                passive: false
            }
        );


        /*
        |--------------------------------------------------------------------------
        | Mobile Touch Move
        |--------------------------------------------------------------------------
        */

        mainImageContainer.addEventListener(
            'touchmove',
            function (event) {

                if (window.innerWidth > 767) {
                    return;
                }


                /*
                | Pinch Zoom
                */

                if (event.touches.length === 2) {

                    event.preventDefault();

                    const currentDistance =
                        getTouchDistance(
                            event.touches[0],
                            event.touches[1]
                        );

                    if (!pinchStartDistance) {
                        return;
                    }

                    const ratio =
                        currentDistance /
                        pinchStartDistance;

                    mobileScale =
                        pinchStartScale *
                        ratio;

                    mobileScale =
                        Math.max(
                            MIN_SCALE,
                            Math.min(
                                MAX_SCALE,
                                mobileScale
                            )
                        );

                    limitMobilePan();

                    applyMobileTransform();

                    return;
                }


                /*
                | Pan Zoomed Image
                */

                if (
                    event.touches.length === 1 &&
                    mobileScale > 1
                ) {

                    event.preventDefault();

                    mainImageContainer.classList.add(
                        'is-zooming'
                    );

                    mainImage.style.transition =
                        'none';

                    const touch =
                        event.touches[0];

                    translateX =
                        startTranslateX +
                        (
                            touch.clientX -
                            dragStartX
                        );

                    translateY =
                        startTranslateY +
                        (
                            touch.clientY -
                            dragStartY
                        );

                    limitMobilePan();

                    applyMobileTransform();
                }
            },
            {
                passive: false
            }
        );


        /*
        |--------------------------------------------------------------------------
        | Mobile Touch End
        |--------------------------------------------------------------------------
        */

        mainImageContainer.addEventListener(
            'touchend',
            function (event) {

                if (window.innerWidth > 767) {
                    return;
                }

                if (
                    event.touches.length < 2
                ) {
                    pinchStartDistance = 0;
                }

                if (
                    event.touches.length === 0
                ) {

                    mainImage.style.transition =
                        'transform 0.15s ease';

                    if (mobileScale <= 1.05) {

                        resetMobileZoom();

                    } else {

                        limitMobilePan();

                        applyMobileTransform();
                    }
                }
            },
            {
                passive: false
            }
        );
    }

    /*
|--------------------------------------------------------------------------
| Mobile Specification Toggle
|--------------------------------------------------------------------------
*/

const specSection = document.querySelector(
    '.pd-specification-section'
);

const specToggle = document.getElementById(
    'pdSpecToggle'
);

const specContent = document.getElementById(
    'pdSpecContent'
);

if (
    specSection &&
    specToggle &&
    specContent
) {

    function syncSpecificationState() {

        // Desktop
        if (window.innerWidth > 768) {

            specSection.classList.add(
                'spec-open'
            );

            specToggle.setAttribute(
                'aria-expanded',
                'true'
            );

        }

        // Mobile
        else {

            specSection.classList.remove(
                'spec-open'
            );

            specToggle.setAttribute(
                'aria-expanded',
                'false'
            );

        }
    }


    specToggle.addEventListener(
        'click',
        function () {

            if (window.innerWidth > 768) {
                return;
            }

            const isOpen =
                specSection.classList.toggle(
                    'spec-open'
                );

            specToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

        }
    );


    window.addEventListener(
        'resize',
        syncSpecificationState
    );


    syncSpecificationState();
}


    /*
    |--------------------------------------------------------------------------
    | Review Star Selection
    |--------------------------------------------------------------------------
    */

    const reviewStarInput =
        document.getElementById(
            'reviewStarInput'
        );

    const reviewRatingInput =
        document.getElementById(
            'reviewRating'
        );

    const selectedRatingText =
        document.getElementById(
            'selectedRatingText'
        );

    let selectedRating = 0;


    if (
        reviewStarInput &&
        reviewRatingInput
    ) {

        const reviewStarButtons =
            reviewStarInput.querySelectorAll(
                '.review-star-button'
            );

        selectedRating = Number(
            reviewStarInput.dataset.selected || 0
        );


        function paintReviewStars(rating) {

            reviewStarButtons.forEach(
                (button) => {

                    const buttonRating =
                        Number(
                            button.dataset.rating
                        );

                    button.classList.toggle(
                        'active',
                        buttonRating <= rating
                    );
                }
            );
        }


        function updateRatingText(rating) {

            if (!selectedRatingText) {
                return;
            }

            const labels = {
                0: 'Select a rating',
                1: '1 star — Poor',
                2: '2 stars — Fair',
                3: '3 stars — Good',
                4: '4 stars — Very Good',
                5: '5 stars — Excellent',
            };

            selectedRatingText.textContent =
                labels[rating] ||
                labels[0];

            selectedRatingText.style.color = '';
        }


        reviewStarButtons.forEach(
            (button) => {

                button.addEventListener(
                    'mouseenter',
                    function () {

                        paintReviewStars(
                            Number(
                                this.dataset.rating
                            )
                        );
                    }
                );


                button.addEventListener(
                    'click',
                    function () {

                        selectedRating =
                            Number(
                                this.dataset.rating
                            );

                        reviewRatingInput.value =
                            selectedRating;

                        reviewStarInput.dataset.selected =
                            selectedRating;

                        paintReviewStars(
                            selectedRating
                        );

                        updateRatingText(
                            selectedRating
                        );
                    }
                );
            }
        );


        reviewStarInput.addEventListener(
            'mouseleave',
            function () {

                paintReviewStars(
                    selectedRating
                );
            }
        );


        paintReviewStars(
            selectedRating
        );

        updateRatingText(
            selectedRating
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Review Form Validation
    |--------------------------------------------------------------------------
    */

    const productReviewForm =
        document.getElementById(
            'productReviewForm'
        );


    productReviewForm?.addEventListener(
        'submit',
        function (event) {

            const rating =
                Number(
                    reviewRatingInput?.value || 0
                );

            if (
                rating >= 1 &&
                rating <= 5
            ) {
                return;
            }

            event.preventDefault();

            if (selectedRatingText) {

                selectedRatingText.textContent =
                    'Please select a rating.';

                selectedRatingText.style.color =
                    '#dc2626';

                selectedRatingText.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                });
            }
        }
    );



});

/* Mobile Customer Reviews Accordion */
document.addEventListener('DOMContentLoaded', function () {
    const reviewSection = document.getElementById('product-reviews');
    const reviewToggle = document.getElementById('reviewToggle');
    const reviewContent = document.getElementById(
        'reviewCollapsibleContent'
    );

    if (!reviewSection || !reviewToggle || !reviewContent) {
        return;
    }

    function toggleReviewContent() {
        if (window.innerWidth > 768) {
            return;
        }

        const isOpen = reviewContent.classList.toggle(
            'review-content-open'
        );

        reviewSection.classList.toggle(
            'review-accordion-open',
            isOpen
        );

        reviewToggle.setAttribute(
            'aria-expanded',
            isOpen ? 'true' : 'false'
        );
    }

    reviewToggle.addEventListener('click', toggleReviewContent);

    reviewToggle.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            toggleReviewContent();
        }
    });

    /* Validation error থাকলে form খোলা থাকবে */
    if (
        reviewContent.classList.contains('review-content-open')
    ) {
        reviewSection.classList.add('review-accordion-open');
        reviewToggle.setAttribute('aria-expanded', 'true');
    }
});