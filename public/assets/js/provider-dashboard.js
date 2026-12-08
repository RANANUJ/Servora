
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       1. PROVIDER MOBILE SIDEBAR
    ===================================================== */

    const sidebar = document.querySelector('.provider-sidebar');
    const toggleButton = document.getElementById('providerSidebarToggle');

    if (sidebar && toggleButton) {

        const backdrop = document.createElement('div');
        backdrop.className = 'provider-sidebar-backdrop';

        document.body.appendChild(backdrop);

        toggleButton.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });

        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });

        const navigationLinks = sidebar.querySelectorAll('.provider-nav-link');

        navigationLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            }
        });
    }


    /* =====================================================
       2. PROVIDER NOTIFICATION POPUP
    ===================================================== */

    const notificationToggle = document.getElementById(
        'providerNotificationToggle'
    );

    const notificationPopup = document.getElementById(
        'providerNotificationPopup'
    );

    const notificationWrapper = document.getElementById(
        'providerNotificationWrapper'
    );

    const notificationList = document.getElementById(
        'providerNotificationList'
    );

    const notificationCount = document.getElementById(
        'providerNotificationCount'
    );

    const notificationClose = document.getElementById(
        'providerNotificationClose'
    );

    if (
        !notificationToggle ||
        !notificationPopup ||
        !notificationList ||
        !notificationCount
    ) {
        return;
    }

    // Read endpoint URLs and CSRF token from the header.
    const feedUrl = notificationToggle.dataset.feedUrl;
    const readUrl = notificationToggle.dataset.readUrl;
    const deleteUrl = notificationToggle.dataset.deleteUrl;
    const openUrl = notificationToggle.dataset.openUrl;
const csrfToken = notificationToggle.getAttribute('data-csrf-token');
    let isLoading = false;


    /* =====================================================
       3. HELPER FUNCTIONS
    ===================================================== */

    // Safely escape notification text.
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];
        });
    }


    // Update the unread notification badge.
    function updateUnreadCount(count) {

        const unread = Math.max(0, parseInt(count, 10) || 0);

        notificationCount.textContent = unread > 99 ? '99+' : unread;

        notificationCount.hidden = unread === 0;
    }


    // Format notification date.
    function formatNotificationDate(dateValue) {

        if (!dateValue) {
            return '';
        }

        const date = new Date(
            String(dateValue).replace(' ', 'T')
        );

        if (Number.isNaN(date.getTime())) {
            return '';
        }

        return date.toLocaleString('en-IN', {
            day: 'numeric',
            month: 'short',
            hour: 'numeric',
            minute: '2-digit'
        });
    }


    // Display an empty, loading or error message.
    function showMessage(message, icon = 'bi-bell') {

        notificationList.innerHTML = `
            <div class="provider-notification-empty">
                <i class="bi ${icon}"></i>
                <p>${escapeHTML(message)}</p>
            </div>
        `;
    }


    /* =====================================================
       4. RENDER NOTIFICATIONS
    ===================================================== */

    function renderNotifications(notifications) {

        if (!Array.isArray(notifications) || notifications.length === 0) {
            showMessage('You have no notifications.', 'bi-bell');
            return;
        }

        notificationList.innerHTML = notifications.map(function (notification) {

            const id = parseInt(notification.id, 10);

            if (!Number.isInteger(id) || id <= 0) {
                return '';
            }

            const isRead = Number(notification.is_read) === 1;

            const title = escapeHTML(notification.title);
            const message = escapeHTML(notification.message);

            const date = escapeHTML(
                formatNotificationDate(notification.created_at)
            );

            // Use the exact URL supplied by the provider header.
            const notificationOpenUrl = openUrl
                ? `${openUrl}?id=${encodeURIComponent(id)}`
                : '#';

            return `
                <div class="provider-notification-item ${isRead ? '' : 'unread'}"
                     data-notification-id="${id}">

                    <a href="${escapeHTML(notificationOpenUrl)}"
                       class="provider-notification-open">

                        <div class="provider-notification-icon">
                            <i class="bi bi-calendar2-check"></i>
                        </div>

                        <div class="provider-notification-copy">

                            <div class="provider-notification-title">
                                ${title}
                            </div>

                            <p>${message}</p>

                            <span class="provider-notification-date">
                                ${date}
                            </span>

                        </div>

                    </a>

                    <div class="provider-notification-actions">

                        ${!isRead ? `
                            <button type="button"
                                    class="provider-notification-action"
                                    data-action="read"
                                    data-id="${id}"
                                    title="Mark as read"
                                    aria-label="Mark notification as read">

                                <i class="bi bi-check2"></i>

                            </button>
                        ` : ''}

                        <button type="button"
                                class="provider-notification-action delete"
                                data-action="delete"
                                data-id="${id}"
                                title="Delete notification"
                                aria-label="Delete notification">

                            <i class="bi bi-trash3"></i>

                        </button>

                    </div>

                </div>
            `;

        }).join('');
    }


    /* =====================================================
       5. LOAD NOTIFICATIONS
    ===================================================== */

    async function loadNotifications() {

        if (isLoading || !feedUrl) {
            return;
        }

        isLoading = true;

        notificationList.innerHTML = `
            <div class="provider-notification-loading">
                <span class="spinner-border spinner-border-sm"
                      role="status"></span>

                <span>Loading notifications...</span>
            </div>
        `;

        try {

            const response = await fetch(feedUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to load notifications.'
                );
            }

            updateUnreadCount(result.unread_count);

            renderNotifications(result.notifications);

        } catch (error) {

            console.error('Provider notification loading error:', error);

            showMessage(
                'Unable to load notifications. Please try again.',
                'bi-exclamation-circle'
            );

        } finally {
            isLoading = false;
        }
    }


    /* =====================================================
       6. OPEN AND CLOSE POPUP
    ===================================================== */

    function openPopup() {

        notificationPopup.hidden = false;

        notificationToggle.setAttribute('aria-expanded', 'true');

        loadNotifications();
    }


    function closePopup() {

        notificationPopup.hidden = true;

        notificationToggle.setAttribute('aria-expanded', 'false');
    }


    // Bell click opens or closes the small popup.
    notificationToggle.addEventListener('click', function (event) {

        event.stopPropagation();

        if (notificationPopup.hidden) {
            openPopup();
        } else {
            closePopup();
        }
    });


    // Close button.
    if (notificationClose) {

        notificationClose.addEventListener('click', function (event) {
            event.stopPropagation();
            closePopup();
        });
    }


    // Clicking outside closes the popup.
    document.addEventListener('click', function (event) {

        if (
            notificationWrapper &&
            !notificationWrapper.contains(event.target)
        ) {
            closePopup();
        }
    });


    // Escape key closes the popup.
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closePopup();
        }
    });


    /* =====================================================
       7. MARK AS READ AND DELETE
    ===================================================== */

    notificationList.addEventListener('click', async function (event) {

        const actionButton = event.target.closest(
            '[data-action][data-id]'
        );

        if (!actionButton) {
            return;
        }

        event.preventDefault();

        const action = actionButton.dataset.action;
        const notificationId = actionButton.dataset.id;

        const endpoint = action === 'read'
            ? readUrl
            : action === 'delete'
                ? deleteUrl
                : null;

        if (!endpoint || !notificationId || !csrfToken) {
            return;
        }

        actionButton.disabled = true;

        const formData = new FormData();

        formData.append('notification_id', notificationId);
        formData.append('csrf_token', csrfToken);

        try {

            const response = await fetch(endpoint, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to update notification.'
                );
            }

            updateUnreadCount(result.unread_count);

            // Refresh the popup using the latest server data.
            await loadNotifications();

        } catch (error) {

            console.error('Provider notification action error:', error);

            actionButton.disabled = false;

            alert(
                error.message || 'Something went wrong. Please try again.'
            );
        }
    });


    /* =====================================================
       8. INITIAL UNREAD COUNT
    ===================================================== */

    // Fetch notifications when a provider dashboard page loads.
    // The popup itself remains closed until the bell is clicked.
    loadNotifications();

});
