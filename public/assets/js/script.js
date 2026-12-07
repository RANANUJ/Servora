
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // CUSTOMER REGISTRATION
    // =====================================

    const registerForm = document.getElementById('registerForm');

    if (registerForm) {

        registerForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const submitButton = registerForm.querySelector(
                'button[type="submit"]'
            );

            const messageBox = document.getElementById('authMessage');

            const originalButtonText = submitButton.innerHTML;

            messageBox.classList.remove('success', 'error');
            messageBox.style.display = 'none';
            messageBox.textContent = '';

            submitButton.disabled = true;
            submitButton.textContent = 'Creating account...';

            try {

                const response = await fetch('/servora/public/register', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },

                    body: new URLSearchParams(
                        new FormData(registerForm)
                    )

                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || 'Registration failed.'
                    );
                }

                messageBox.classList.add('success');
                messageBox.textContent = result.message;
                messageBox.style.display = 'block';

                setTimeout(function () {

                    if (result.redirect) {
                        window.location.href = result.redirect;
                    } else {
                        window.location.href = '/servora/public/login';
                    }

                }, 1500);

            } catch (error) {

                messageBox.classList.add('error');
                messageBox.textContent = error.message;
                messageBox.style.display = 'block';

            } finally {

                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;

            }

        });

    }


    // =====================================
    // CUSTOMER LOGIN
    // =====================================

    const loginForm = document.getElementById('loginForm');

    if (loginForm) {

        loginForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const submitButton = loginForm.querySelector(
                'button[type="submit"]'
            );

            const messageBox = document.getElementById('authMessage');

            const originalButtonText = submitButton.innerHTML;

            messageBox.classList.remove('success', 'error');
            messageBox.style.display = 'none';
            messageBox.textContent = '';

            submitButton.disabled = true;
            submitButton.textContent = 'Signing in...';

            try {

                const response = await fetch('/servora/public/login', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },

                    body: new URLSearchParams(
                        new FormData(loginForm)
                    )

                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || 'Login failed.'
                    );
                }

                messageBox.classList.add('success');
                messageBox.textContent = result.message;
                messageBox.style.display = 'block';

                setTimeout(function () {

                    if (result.redirect) {
                        window.location.href = result.redirect;
                    } else {
                        window.location.href = '/servora/public/dashboard';
                    }

                }, 1000);

            } catch (error) {

                messageBox.classList.add('error');
                messageBox.textContent = error.message;
                messageBox.style.display = 'block';

            } finally {

                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | CATEGORY STRIP SCROLLING
    |--------------------------------------------------------------------------
    */

    const categoryStrip = document.getElementById('svCategoryStrip');

    const categoryLeftButton = document.getElementById('svCategoryLeft');

    const categoryRightButton = document.getElementById('svCategoryRight');

    if (categoryStrip) {

        function updateCategoryArrows() {

            const maxScroll =
                categoryStrip.scrollWidth - categoryStrip.clientWidth;

            if (categoryLeftButton) {
                categoryLeftButton.disabled =
                    categoryStrip.scrollLeft <= 2;
            }

            if (categoryRightButton) {
                categoryRightButton.disabled =
                    categoryStrip.scrollLeft >= maxScroll - 2;
            }
        }

        // Scroll left
        if (categoryLeftButton) {

            categoryLeftButton.addEventListener('click', function () {

                categoryStrip.scrollBy({
                    left: -250,
                    behavior: 'smooth'
                });

            });
        }

        // Scroll right
        if (categoryRightButton) {

            categoryRightButton.addEventListener('click', function () {

                categoryStrip.scrollBy({
                    left: 250,
                    behavior: 'smooth'
                });

            });
        }

        // Mouse drag scrolling

        let isDragging = false;

        let dragStartX = 0;

        let dragStartScroll = 0;

        categoryStrip.addEventListener('mousedown', function (event) {

            if (event.button !== 0) {
                return;
            }

            isDragging = true;

            dragStartX = event.pageX;

            dragStartScroll = categoryStrip.scrollLeft;

            categoryStrip.classList.add('is-dragging');
        });

        categoryStrip.addEventListener('mousemove', function (event) {

            if (!isDragging) {
                return;
            }

            event.preventDefault();

            const distance = event.pageX - dragStartX;

            categoryStrip.scrollLeft =
                dragStartScroll - distance;
        });

        // Stop dragging

        function stopCategoryDragging() {

            isDragging = false;

            categoryStrip.classList.remove('is-dragging');
        }

        document.addEventListener('mouseup', stopCategoryDragging);

        categoryStrip.addEventListener(
            'mouseleave',
            stopCategoryDragging
        );

        // Mouse wheel scrolling

        categoryStrip.addEventListener('wheel', function (event) {

            if (Math.abs(event.deltaY) > Math.abs(event.deltaX)) {

                event.preventDefault();

                categoryStrip.scrollLeft += event.deltaY;
            }

        }, {
            passive: false
        });

        // Update arrows when scrolling

        categoryStrip.addEventListener(
            'scroll',
            updateCategoryArrows
        );

        // Update arrows when window size changes

        window.addEventListener(
            'resize',
            updateCategoryArrows
        );

        // Initial arrow state

        updateCategoryArrows();
    }


    
/*
|--------------------------------------------------------------------------
| POPULAR SERVICES - INFINITE SMOOTH MOUSE WHEEL SCROLLING
|--------------------------------------------------------------------------
| - Smooth horizontal animation
| - Infinite looping
| - No automatic movement
| - No vertical page scrolling while hovering over carousel
| - No duplicate initialization
|--------------------------------------------------------------------------
*/

const popularTrack = document.querySelector(
    '.homepage-guest-services .featured-services-track'
);

if (
    popularTrack &&
    popularTrack.dataset.infiniteScrollInitialized !== 'true'
) {

    const originalCards = Array.from(popularTrack.children);

    if (originalCards.length > 1) {

        popularTrack.dataset.infiniteScrollInitialized = 'true';

        // Disable native snapping and smooth scrolling.
        popularTrack.style.scrollBehavior = 'auto';
        popularTrack.style.scrollSnapType = 'none';

        // Get the gap between cards.
        const styles = getComputedStyle(popularTrack);

        const gap = parseFloat(styles.columnGap || styles.gap) || 0;

        // Calculate the complete width of one card group,
        // including the gap between the last and first cards.
        function getGroupWidth() {

            return originalCards.reduce(function (total, card) {

                return total + card.getBoundingClientRect().width;

            }, 0) + (gap * originalCards.length);

        }

        const groupWidth = getGroupWidth();

        if (groupWidth > popularTrack.clientWidth) {

            // Create previous and next duplicate groups.
            const before = document.createDocumentFragment();
            const after = document.createDocumentFragment();

            originalCards.forEach(function (card) {

                before.appendChild(card.cloneNode(true));
                after.appendChild(card.cloneNode(true));

            });

            popularTrack.prepend(before);
            popularTrack.appendChild(after);

            // Start from the original service group.
            popularTrack.scrollLeft = groupWidth;

            let targetScroll = groupWidth;
            let animationFrame = null;

            /*
            |--------------------------------------------------------------------------
            | INFINITE POSITION RESET
            |--------------------------------------------------------------------------
            */

            function normalizePosition() {

                const current = popularTrack.scrollLeft;

                // Moving beyond the last original group.
                if (current >= groupWidth * 2) {

                    popularTrack.scrollLeft =
                        current - groupWidth;

                    targetScroll -= groupWidth;

                }

                // Moving before the first original group.
                else if (current < groupWidth) {

                    popularTrack.scrollLeft =
                        current + groupWidth;

                    targetScroll += groupWidth;

                }

            }

            /*
            |--------------------------------------------------------------------------
            | SMOOTH ANIMATION
            |--------------------------------------------------------------------------
            */

            function animateScroll() {

                normalizePosition();

                const current = popularTrack.scrollLeft;

                const distance = targetScroll - current;

                // Finish animation when target is reached.
                if (Math.abs(distance) < 0.5) {

                    popularTrack.scrollLeft = targetScroll;

                    animationFrame = null;

                    return;

                }

                // Smooth animation speed.
                popularTrack.scrollLeft =
                    current + (distance * 0.12);

                animationFrame = requestAnimationFrame(
                    animateScroll
                );

            }

            /*
            |--------------------------------------------------------------------------
            | MOUSE WHEEL CONTROL
            |--------------------------------------------------------------------------
            */

            popularTrack.addEventListener('wheel', function (event) {

                // Convert vertical mouse wheel into horizontal scrolling.
                if (Math.abs(event.deltaY) <= Math.abs(event.deltaX)) {
                    return;
                }

                // Prevent the webpage from moving vertically.
                event.preventDefault();

                // Add wheel movement to the animation target.
                targetScroll += event.deltaY * 1.2;

                // Start animation if it is not already running.
                if (animationFrame === null) {

                    animationFrame = requestAnimationFrame(
                        animateScroll
                    );

                }

            }, {
                passive: false
            });

        } else {

            popularTrack.dataset.infiniteScrollInitialized = 'false';

        }

    }

}


});
