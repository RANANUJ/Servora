</div>
    </main>
</div>

<!-- Customer logout confirmation modal -->
<div class="modal fade customer-logout-modal" id="customerLogoutModal" tabindex="-1" aria-labelledby="customerLogoutTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="customer-logout-modal-icon"><i class="bi bi-box-arrow-right"></i></div>
            <h2 id="customerLogoutTitle">Log out of Servora?</h2>
            <p>Are you sure you want to log out of your account?</p>
            <div class="customer-logout-modal-actions">
                <button type="button" class="customer-outline-button" data-bs-dismiss="modal">Stay logged in</button>
                <a href="<?= APP_URL ?>/logout" class="customer-primary-button customer-logout-confirm">Yes, log out</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ------------------------------------------
       EXISTING CUSTOMER SIDEBAR AND LOGOUT
    ------------------------------------------ */
    const sidebar = document.getElementById('customerSidebar');
    const menuToggle = document.getElementById('customerMenuToggle');
    const logoutModalElement = document.getElementById('customerLogoutModal');

    const logoutModal = logoutModalElement && window.bootstrap
        ? new bootstrap.Modal(logoutModalElement)
        : null;

    document.querySelectorAll('[data-confirm-logout]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();

            if (logoutModal) {
                logoutModal.show();
            } else if (window.confirm('Are you sure you want to log out?')) {
                window.location.href = link.href;
            }
        });
    });

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('is-open');
        });
    }

    /* ------------------------------------------
       CUSTOMER NOTIFICATION POPUP
    ------------------------------------------ */
    const notificationWrapper = document.getElementById('customerNotificationWrapper');

    if (notificationWrapper) {
        const toggleButton = document.getElementById('customerNotificationToggle');
        const popup = document.getElementById('customerNotificationPopup');
        const closeButton = document.getElementById('customerNotificationClose');
        const notificationList = document.getElementById('customerNotificationList');
        const notificationBadge = document.getElementById('customerNotificationBadge');
        const notificationSubtitle = document.getElementById('customerNotificationSubtitle');

        const feedUrl = notificationWrapper.dataset.feedUrl;
        const readUrl = notificationWrapper.dataset.readUrl;
        const deleteUrl = notificationWrapper.dataset.deleteUrl;
        const csrfToken = notificationWrapper.dataset.csrfToken;

        let notificationsLoaded = false;
        let loadingNotifications = false;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value === null || value === undefined ? '' : String(value);
            return element.innerHTML;
        }

        function updateUnreadBadge(count) {
            const unreadCount = Math.max(0, parseInt(count, 10) || 0);

            if (notificationBadge) {
                notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                notificationBadge.classList.toggle('d-none', unreadCount === 0);
            }
        }

        function setPopupOpen(isOpen) {
            if (!popup || !toggleButton) return;

            popup.hidden = !isOpen;
            popup.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
            toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (isOpen) {
                loadNotifications();
            }
        }

        function formatNotificationDate(dateValue) {
            if (!dateValue) return '';

            const date = new Date(String(dateValue).replace(' ', 'T'));

            if (Number.isNaN(date.getTime())) {
                return String(dateValue);
            }

            return date.toLocaleString('en-IN', {
                day: 'numeric',
                month: 'short',
                hour: 'numeric',
                minute: '2-digit'
            });
        }

        function getNotificationDestination(notification) {
            const bookingId = parseInt(notification.related_booking_id, 10);

            if (bookingId > 0) {
                return '<?= APP_URL ?>/booking/details?id=' + encodeURIComponent(bookingId);
            }

            return '<?= APP_URL ?>/dashboard';
        }

        function renderNotifications(notifications) {
            if (!notificationList) return;

            if (!Array.isArray(notifications) || notifications.length === 0) {
                notificationList.innerHTML = `
                    <div class="customer-notification-empty">
                        <span class="customer-notification-empty-icon"><i class="bi bi-bell-slash"></i></span>
                        <strong>You're all caught up!</strong>
                        <p>You don't have any notifications right now.</p>
                    </div>
                `;
                return;
            }

            notificationList.innerHTML = notifications.map(function (notification) {
                const id = parseInt(notification.id, 10);
                const isUnread = parseInt(notification.is_read, 10) === 0;
                const title = escapeHtml(notification.title || 'Notification');
                const message = escapeHtml(notification.message || '');
                const createdAt = escapeHtml(formatNotificationDate(notification.created_at));

                return `
                    <div class="customer-notification-item ${isUnread ? 'is-unread' : ''}" data-notification-id="${id}">
                        <button
                            type="button"
                            class="customer-notification-content"
                            data-open-notification="${id}"
                            aria-label="Open notification: ${title}"
                        >
                            <span class="customer-notification-status" aria-hidden="true"></span>
                            <span class="customer-notification-text">
                                <strong>${title}</strong>
                                <span>${message}</span>
                                <small><i class="bi bi-clock"></i> ${createdAt}</small>
                            </span>
                        </button>
                        <button
                            type="button"
                            class="customer-notification-delete"
                            data-delete-notification="${id}"
                            aria-label="Delete notification"
                            title="Delete notification"
                        >
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                `;
            }).join('');
        }

        async function loadNotifications(forceRefresh) {
            if (loadingNotifications || (!forceRefresh && notificationsLoaded)) return;

            loadingNotifications = true;

            if (notificationList) {
                notificationList.innerHTML = `
                    <div class="customer-notification-loading">
                        <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                        <span>Loading notifications...</span>
                    </div>
                `;
            }

            try {
                const response = await fetch(feedUrl, {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Unable to load notifications.');
                }

                renderNotifications(data.notifications || []);
                updateUnreadBadge(data.unread_count);
                notificationsLoaded = true;

                if (notificationSubtitle) {
                    const total = (data.notifications || []).length;
                    notificationSubtitle.textContent = total === 1
                        ? '1 recent notification'
                        : total + ' recent notifications';
                }
            } catch (error) {
                if (notificationList) {
                    notificationList.innerHTML = `
                        <div class="customer-notification-error">
                            <i class="bi bi-exclamation-circle"></i>
                            <p>${escapeHtml(error.message || 'Unable to load notifications.')}</p>
                            <button type="button" id="customerNotificationRetry">Try again</button>
                        </div>
                    `;
                }
            } finally {
                loadingNotifications = false;
            }
        }

        async function sendNotificationAction(url, notificationId) {
            const formData = new FormData();
            formData.append('csrf_token', csrfToken);
            formData.append('notification_id', notificationId);

            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to complete this action.');
            }

            if (typeof data.unread_count !== 'undefined') {
                updateUnreadBadge(data.unread_count);
            }

            return data;
        }

        async function openNotification(notificationId) {
            const item = notificationList.querySelector(
                '[data-notification-id="' + notificationId + '"]'
            );

            if (!item) return;

            const notification = (window.customerNotifications || []).find(function (entry) {
                return parseInt(entry.id, 10) === notificationId;
            });

            const destination = notification
                ? getNotificationDestination(notification)
                : '<?= APP_URL ?>/dashboard';

            try {
                await sendNotificationAction(readUrl, notificationId);
                item.classList.remove('is-unread');
                window.location.href = destination;
            } catch (error) {
                window.alert(error.message || 'Unable to open this notification.');
            }
        }

        async function deleteNotification(notificationId, button) {
            if (button) button.disabled = true;

            try {
                const data = await sendNotificationAction(deleteUrl, notificationId);
                const item = notificationList.querySelector(
                    '[data-notification-id="' + notificationId + '"]'
                );

                if (item) item.remove();

                if (window.customerNotifications) {
                    window.customerNotifications = window.customerNotifications.filter(function (entry) {
                        return parseInt(entry.id, 10) !== notificationId;
                    });
                }

                const remainingItems = notificationList.querySelectorAll('.customer-notification-item');

                if (remainingItems.length === 0) {
                    renderNotifications([]);
                }

                if (notificationSubtitle) {
                    notificationSubtitle.textContent = remainingItems.length === 1
                        ? '1 recent notification'
                        : remainingItems.length + ' recent notifications';
                }
            } catch (error) {
                if (button) button.disabled = false;
                window.alert(error.message || 'Unable to delete this notification.');
            }
        }

        // Keep the notification objects available for their booking destinations.
        const originalRenderNotifications = renderNotifications;
        renderNotifications = function (notifications) {
            window.customerNotifications = Array.isArray(notifications) ? notifications : [];
            originalRenderNotifications(notifications);
        };

        if (toggleButton) {
            toggleButton.addEventListener('click', function () {
                const isOpen = toggleButton.getAttribute('aria-expanded') === 'true';
                setPopupOpen(!isOpen);
            });
        }

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                setPopupOpen(false);
            });
        }

        if (notificationList) {
            notificationList.addEventListener('click', function (event) {
                const retryButton = event.target.closest('#customerNotificationRetry');

                if (retryButton) {
                    loadNotifications(true);
                    return;
                }

                const deleteButton = event.target.closest('[data-delete-notification]');

                if (deleteButton) {
                    event.stopPropagation();
                    deleteNotification(
                        parseInt(deleteButton.dataset.deleteNotification, 10),
                        deleteButton
                    );
                    return;
                }

                const openButton = event.target.closest('[data-open-notification]');

                if (openButton) {
                    openNotification(parseInt(openButton.dataset.openNotification, 10));
                }
            });
        }

        document.addEventListener('click', function (event) {
            if (
                popup &&
                toggleButton &&
                toggleButton.getAttribute('aria-expanded') === 'true' &&
                !notificationWrapper.contains(event.target)
            ) {
                setPopupOpen(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && toggleButton && toggleButton.getAttribute('aria-expanded') === 'true') {
                setPopupOpen(false);
                toggleButton.focus();
            }
        });
    }

    /* Close the mobile sidebar when clicking outside it. */
    document.addEventListener('click', function (event) {
        if (
            sidebar &&
            menuToggle &&
            sidebar.classList.contains('is-open') &&
            !sidebar.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            sidebar.classList.remove('is-open');
        }
    });
});
</script>

</body>
</html>