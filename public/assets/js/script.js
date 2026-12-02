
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

    /*
    |--------------------------------------------------------------------------
    | Update arrow button states
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Scroll left
    |--------------------------------------------------------------------------
    */

    if (categoryLeftButton) {

        categoryLeftButton.addEventListener('click', function () {

            categoryStrip.scrollBy({
                left: -250,
                behavior: 'smooth'
            });

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Scroll right
    |--------------------------------------------------------------------------
    */

    if (categoryRightButton) {

        categoryRightButton.addEventListener('click', function () {

            categoryStrip.scrollBy({
                left: 250,
                behavior: 'smooth'
            });

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Mouse drag scrolling
    |--------------------------------------------------------------------------
    */

    let isDragging = false;

    let dragStartX = 0;

    let dragStartScroll = 0;

    categoryStrip.addEventListener('mousedown', function (event) {

        // Only use the left mouse button.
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

    /*
    |--------------------------------------------------------------------------
    | Stop dragging
    |--------------------------------------------------------------------------
    */

    function stopCategoryDragging() {

        isDragging = false;

        categoryStrip.classList.remove('is-dragging');
    }

    document.addEventListener('mouseup', stopCategoryDragging);

    categoryStrip.addEventListener(
        'mouseleave',
        stopCategoryDragging
    );

    /*
    |--------------------------------------------------------------------------
    | Mouse wheel scrolling
    |--------------------------------------------------------------------------
    */

    categoryStrip.addEventListener('wheel', function (event) {

        // Convert vertical wheel movement into horizontal movement.
        if (Math.abs(event.deltaY) > Math.abs(event.deltaX)) {

            event.preventDefault();

            categoryStrip.scrollLeft += event.deltaY;
        }

    }, {
        passive: false
    });

    /*
    |--------------------------------------------------------------------------
    | Update arrows when scrolling
    |--------------------------------------------------------------------------
    */

    categoryStrip.addEventListener(
        'scroll',
        updateCategoryArrows
    );

    /*
    |--------------------------------------------------------------------------
    | Update arrows when window size changes
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'resize',
        updateCategoryArrows
    );

    /*
    |--------------------------------------------------------------------------
    | Initial arrow state
    |--------------------------------------------------------------------------
    */

    updateCategoryArrows();
}
});
