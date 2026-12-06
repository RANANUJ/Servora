
<?php

$notifications = $notifications ?? [];
$unreadNotifications = (int) ($unreadNotifications ?? 0);

$activePage = 'notifications';
$pageTitle = 'Notifications';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

include APP_ROOT . '/app/views/dashboard/_shell-start.php';

?>

<section class="customer-page-heading-row">

    <div>
        <span class="customer-page-kicker">STAY IN THE LOOP</span>

        <h1>Notifications</h1>

        <p>Updates about your bookings and Servora account.</p>
    </div>

    <?php if ($unreadNotifications > 0): ?>

        <button
            class="customer-outline-button"
            type="button"
            id="markAllNotificationsRead"
        >
            <i class="bi bi-check2-all"></i> Mark all as read
        </button>

    <?php endif; ?>

</section>

<section class="customer-page-panel">

    <div class="customer-panel-heading">

        <div>
            <span class="customer-panel-kicker">YOUR UPDATES</span>

            <h2><?= count($notifications) ?> notifications</h2>
        </div>

        <span class="customer-notification-summary">
            <?= $unreadNotifications ?> unread
        </span>

    </div>

    <div
        class="customer-form-feedback"
        id="notificationFeedback"
        role="status"
        aria-live="polite"
    ></div>

    <?php if ($notifications): ?>

        <div class="customer-notification-list customer-notification-list-page">

            <?php foreach ($notifications as $notification): ?>

                <article
                    class="customer-notification-row <?= empty($notification['is_read']) ? 'is-unread' : '' ?>"
                    data-notification-id="<?= (int) $notification['id'] ?>"
                >

                    <span class="customer-notification-icon">
                        <i class="bi bi-bell"></i>
                    </span>

                    <div class="customer-notification-copy">

                        <strong>
                            <?= htmlspecialchars($notification['title'] ?? 'Notification', ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        <p>
                            <?= htmlspecialchars($notification['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <small>
                            <?= !empty($notification['created_at'])
                                ? date('d M Y · h:i A', strtotime($notification['created_at']))
                                : '' ?>
                        </small>

                    </div>

                    <div class="customer-notification-actions">

                        <?php if (empty($notification['is_read'])): ?>

                            <span
                                class="customer-unread-dot"
                                title="Unread"
                            ></span>

                            <button
                                type="button"
                                class="customer-mark-read"
                                data-id="<?= (int) $notification['id'] ?>"
                            >
                                Mark read
                            </button>

                        <?php else: ?>

                            <span class="customer-read-label">
                                Read
                            </span>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="customer-empty-state">

            <span>
                <i class="bi bi-bell-slash"></i>
            </span>

            <strong>You're all caught up</strong>

            <p>
                New booking updates and account notifications will appear here.
            </p>

        </div>

    <?php endif; ?>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const csrf = <?= json_encode($csrfToken) ?>;
    const feedback = document.getElementById('notificationFeedback');

    function showFeedback(message, type) {

        if (!feedback) return;

        feedback.textContent = message;
        feedback.className = 'customer-form-feedback ' + type;
    }

    function refreshUnreadBadges(nextCount) {

        const badge = document.querySelector('.customer-unread-count');

        if (nextCount > 0) {

            if (badge) badge.textContent = String(nextCount);

        } else if (badge) {

            badge.remove();
        }

        const bell = document.querySelector('.customer-topbar-bell');

        if (bell) {

            let dot = bell.querySelector('span');

            if (nextCount > 0 && !dot) {

                dot = document.createElement('span');
                bell.appendChild(dot);
            }

            if (nextCount === 0 && dot) {
                dot.remove();
            }
        }

        const summary = document.querySelector('.customer-notification-summary');

        if (summary) {
            summary.textContent = nextCount + ' unread';
        }
    }

    async function postRead(url, data) {

        const body = new URLSearchParams({
            csrf_token: csrf,
            ...data
        });

        const response = await fetch(url, {
            method: 'POST',

            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json'
            },

            body: body
        });

        let result;

        try {

            result = await response.json();

        } catch (error) {

            throw new Error(
                'The server returned an unexpected response. Please try again.'
            );
        }

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || 'Unable to update notifications.'
            );
        }

        return result;
    }

    document.querySelectorAll('.customer-mark-read').forEach(function (button) {

        button.addEventListener('click', async function () {

            button.disabled = true;

            try {

                const result = await postRead(
                    '<?= APP_URL ?>/dashboard/notifications/read',
                    {
                        notification_id: button.dataset.id
                    }
                );

                const row = button.closest('.customer-notification-row');

                if (row && row.classList.contains('is-unread')) {

                    const unreadCount = document.querySelectorAll(
                        '.customer-notification-row.is-unread'
                    ).length;

                    row.classList.remove('is-unread');

                    refreshUnreadBadges(
                        Math.max(0, unreadCount - 1)
                    );
                }

                button.replaceWith(
                    Object.assign(document.createElement('span'), {
                        className: 'customer-read-label',
                        textContent: 'Read'
                    })
                );

                const dot = row
                    ? row.querySelector('.customer-unread-dot')
                    : null;

                if (dot) dot.remove();

                showFeedback(
                    result.message || 'Notification marked as read.',
                    'is-success'
                );

            } catch (error) {

                showFeedback(error.message, 'is-error');
                button.disabled = false;
            }
        });
    });

    const markAll = document.getElementById('markAllNotificationsRead');

    if (markAll) {

        markAll.addEventListener('click', async function () {

            markAll.disabled = true;

            try {

                const result = await postRead(
                    '<?= APP_URL ?>/dashboard/notifications/read-all',
                    {}
                );

                document.querySelectorAll('.customer-notification-row').forEach(function (row) {

                    row.classList.remove('is-unread');

                    const dot = row.querySelector('.customer-unread-dot');

                    if (dot) dot.remove();

                    const action = row.querySelector('.customer-mark-read');

                    if (action) {

                        action.replaceWith(
                            Object.assign(document.createElement('span'), {
                                className: 'customer-read-label',
                                textContent: 'Read'
                            })
                        );
                    }
                });

                markAll.remove();

                refreshUnreadBadges(0);

                showFeedback(
                    result.message || 'All notifications marked as read.',
                    'is-success'
                );

            } catch (error) {

                showFeedback(error.message, 'is-error');
                markAll.disabled = false;
            }
        });
    }

});
</script>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
