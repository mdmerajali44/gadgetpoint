document.addEventListener(
    'DOMContentLoaded',
    function () {

        const sliders = document.querySelectorAll(
            '[data-category-slider]'
        );

        sliders.forEach(function (slider) {

            const track = slider.querySelector(
                '.category-product-track'
            );

            if (!track) {
                return;
            }

            let intervalId = null;
            let isSliding = false;
            let isPaused = false;

            function getVisibleCount() {
                return window.innerWidth <= 768
                    ? 3
                    : 5;
            }

            function getSlideDistance() {
                const firstCard =
                    track.querySelector(
                        '.product-card'
                    );

                if (!firstCard) {
                    return 0;
                }

                const trackStyle =
                    window.getComputedStyle(track);

                const gap =
                    parseFloat(
                        trackStyle.columnGap
                    ) || 0;

                return (
                    firstCard
                        .getBoundingClientRect()
                        .width +
                    gap
                );
            }

            function canSlide() {
                const cards =
                    track.querySelectorAll(
                        '.product-card'
                    );

                return (
                    cards.length >
                    getVisibleCount()
                );
            }

            function slideNext() {
                if (
                    isPaused ||
                    isSliding ||
                    !canSlide()
                ) {
                    return;
                }

                const distance =
                    getSlideDistance();

                if (!distance) {
                    return;
                }

                isSliding = true;

                track.classList.add(
                    'is-sliding'
                );

                track.style.transform =
                    `translateX(-${distance}px)`;
            }

            track.addEventListener(
                'transitionend',
                function (event) {

                    if (
                        event.propertyName !==
                        'transform'
                    ) {
                        return;
                    }

                    const firstCard =
                        track.querySelector(
                            '.product-card'
                        );

                    if (firstCard) {
                        track.appendChild(
                            firstCard
                        );
                    }

                    track.classList.remove(
                        'is-sliding'
                    );

                    track.style.transform =
                        'translateX(0)';

                    isSliding = false;
                }
            );

            function startSlider() {
                window.clearInterval(
                    intervalId
                );

                if (!canSlide()) {
                    return;
                }

                intervalId =
                    window.setInterval(
                        slideNext,
                        5000
                    );
            }

            slider.addEventListener(
                'mouseenter',
                function () {
                    isPaused = true;
                }
            );

            slider.addEventListener(
                'mouseleave',
                function () {
                    isPaused = false;
                }
            );

            slider.addEventListener(
                'touchstart',
                function () {
                    isPaused = true;
                },
                {
                    passive: true,
                }
            );

            slider.addEventListener(
                'touchend',
                function () {
                    window.setTimeout(
                        function () {
                            isPaused = false;
                        },
                        1500
                    );
                },
                {
                    passive: true,
                }
            );

            window.addEventListener(
                'resize',
                function () {
                    track.classList.remove(
                        'is-sliding'
                    );

                    track.style.transform =
                        'translateX(0)';

                    isSliding = false;

                    startSlider();
                }
            );

            document.addEventListener(
                'visibilitychange',
                function () {
                    if (document.hidden) {
                        window.clearInterval(
                            intervalId
                        );
                    } else {
                        startSlider();
                    }
                }
            );

            startSlider();
        });
    }
);