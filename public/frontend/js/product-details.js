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

    if (mainImageContainer && mainImage) {
        thumbnailButtons.forEach((button, index) => {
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
                    mainImageContainer.classList.remove(
                        'is-zooming'
                    );

                    mainImage.style.transformOrigin =
                        'center center';

                    mainImage.src = thumbnailImage.src;
                    mainImage.alt = thumbnailImage.alt;

                    thumbnailButtons.forEach(
                        (currentButton) => {
                            currentButton.classList.remove(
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
        });

        /*
        |--------------------------------------------------------------------------
        | Mouse Zoom
        |--------------------------------------------------------------------------
        */

        mainImageContainer.addEventListener(
            'mouseenter',
            function () {
                if (window.innerWidth <= 767) {
                    return;
                }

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
                    event.clientX - rect.left;

                const mouseY =
                    event.clientY - rect.top;

                const positionX =
                    (mouseX / rect.width) * 100;

                const positionY =
                    (mouseY / rect.height) * 100;

                mainImage.style.transformOrigin =
                    `${positionX}% ${positionY}%`;
            }
        );

        mainImageContainer.addEventListener(
            'mouseleave',
            function () {
                mainImageContainer.classList.remove(
                    'is-zooming'
                );

                mainImage.style.transformOrigin =
                    'center center';
            }
        );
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

    if (reviewStarInput && reviewRatingInput) {
        const reviewStarButtons =
            reviewStarInput.querySelectorAll(
                '.review-star-button'
            );

        selectedRating = Number(
            reviewStarInput.dataset.selected || 0
        );

        function paintReviewStars(rating) {
            reviewStarButtons.forEach((button) => {
                const buttonRating = Number(
                    button.dataset.rating
                );

                button.classList.toggle(
                    'active',
                    buttonRating <= rating
                );
            });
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
                labels[rating] || labels[0];
        }

        reviewStarButtons.forEach((button) => {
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
                    selectedRating = Number(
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
        });

        reviewStarInput.addEventListener(
            'mouseleave',
            function () {
                paintReviewStars(
                    selectedRating
                );
            }
        );

        paintReviewStars(selectedRating);
        updateRatingText(selectedRating);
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
            const rating = Number(
                reviewRatingInput?.value || 0
            );

            if (rating >= 1 && rating <= 5) {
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