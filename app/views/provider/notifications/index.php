
<?php

$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$notifications = $notifications ?? [];
$unreadCount = (int) ($unreadCount ?? 0);
$csrfToken = $csrfToken ?? Csrf::token();

$notificationMessage = $notificationMessage ?? null;
$notificationError = $notificationError ?? null;

$activePage = 'notifications';
$pageTitle = 'Notifications';

require APP_ROOT . '/app/views/provider/layouts/header.php';

?>

<style>
/* NOTIFICATION ROW */

.provider-notification-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 18px 20px;
    border-bottom: 1px solid var(--border, #E8E8E8);
    transition: background 0.2s ease;
}

.provider-notification-item:last-child {
    border-bottom: none;
}

.provider-notification-item.unread {
    background: rgba(210, 18, 22, 0.035);
}

.provider-notification-main {
    display: flex;
    align-items: center;
    gap: 15px;
    flex: 1;
    min-width: 0;
    color: inherit;
    text-decoration: none;
    cursor: pointer;
}

.provider-notification-main:hover {
    color: inherit;
}

.provider-notification-main:hover .provider-notification-title strong {
    color: #D21216;
}

.provider-notification-copy {
    flex: 1;
    min-width: 0;
}

.provider-notification-copy p {
    margin-bottom: 7px;
    overflow-wrap: anywhere;
}

.provider-notification-copy small {
    display: block;
}

.provider-notification-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    flex-shrink: 0;
}

.provider-notification-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 35px;
    padding: 7px 11px;
    border: 1px solid #E5E5E5;
    border-radius: 7px;
    background: #FFFFFF;
    color: #0E1A30;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.provider-notification-action:hover {
    border-color: #D21216;
    color: #D21216;
}

.provider-notification-action.delete:hover {
    background: #FFF1F1;
    border-color: #D21216;
    color: #D21216;
}

.provider-notification-open {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #64748B;
    font-size: 17px;
}

.provider-notification-open:hover {
    color: #D21216;
}

.provider-notification-alert {
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 8px;
    font-size: 14px;
}

.provider-notification-alert.success {
    background: #EAF7EF;
    color: #176B38;
    border: 1px solid #C8E8D2;
}

.provider-notification-alert.error {
    background: #FFF0F0;
    color: #B42318;
    border: 1px solid #F3CACA;
}

@media (max-width: 767px) {
    .provider-notification-item {
        align-items: flex-start;
        flex-wrap: wrap;
        padding: 15px;
    }

    .provider-notification-main {
        align-items: flex-start;
        flex-basis: 100%;
    }

    .provider-notification-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>

<div class="provider-page">

    <section class="provider-page-heading">
        <div>
            <span class="provider-eyebrow">STAY UPDATED</span>
            <h1>Notifications</h1>
            <p>Booking requests and important updates for your provider account.</p>
        </div>

        <div class="provider-notification-count">
            <i class="bi bi-bell"></i>
            <?= $unreadCount ?> unread
        </div>
    </section>

    <?php if (!empty($notificationMessage)): ?>
        <div class="provider-notification-alert success" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <?= $escape($notificationMessage) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($notificationError)): ?>
        <div class="provider-notification-alert error" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= $escape($notificationError) ?>
        </div>
    <?php endif; ?>

    <section class="provider-panel-card">

        <div class="provider-panel-heading">
            <div>
                <span class="provider-panel-kicker">YOUR ACTIVITY</span>
                <h2>All notifications</h2>
                <p>Your latest account and booking updates.</p>
            </div>
        </div>

        <?php if (!empty($notifications)): ?>

            <div class="provider-notification-list">

                <?php foreach ($notifications as $notification): ?>

                    <?php
                    $notificationId = (int) ($notification['id'] ?? 0);
                    $isUnread = empty($notification['is_read']);

                    $openUrl = APP_URL . '/provider/notifications/open?id=' . $notificationId;

                    $createdAt = '';

                    if (!empty($notification['created_at'])) {
                        $timestamp = strtotime($notification['created_at']);

                        if ($timestamp !== false) {
                            $createdAt = date('d M Y, h:i A', $timestamp);
                        }
                    }
                    ?>

                    <article class="provider-notification-item <?= $isUnread ? 'unread' : '' ?>">

                        <!-- Clicking this area opens the notification. -->
                        <a
                            class="provider-notification-main"
                            href="<?= $escape($openUrl) ?>"
                            aria-label="Open notification: <?= $escape($notification['title'] ?? 'Notification') ?>"
                        >

                            <div class="provider-notification-icon">
                                <?php if (($notification['type'] ?? '') === 'booking'): ?>
                                    <i class="bi bi-calendar2-check"></i>
                                <?php elseif (($notification['type'] ?? '') === 'account'): ?>
                                    <i class="bi bi-person-check"></i>
                                <?php else: ?>
                                    <i class="bi bi-bell"></i>
                                <?php endif; ?>
                            </div>

                            <div class="provider-notification-copy">

                                <div class="provider-notification-title">
                                    <strong>
                                        <?= $escape($notification['title'] ?? 'Notification') ?>
                                    </strong>

                                    <?php if ($isUnread): ?>
                                        <span class="provider-unread-label">NEW</span>
                                    <?php endif; ?>
                                </div>

                                <p>
                                    <?= $escape($notification['message'] ?? '') ?>
                                </p>

                                <small>
                                    <?= $escape($createdAt) ?>
                                </small>

                            </div>

                            <span class="provider-notification-open" aria-hidden="true">
                                <i class="bi bi-arrow-up-right"></i>
                            </span>

                        </a>

                        <!-- Individual notification actions. -->
                        <div class="provider-notification-actions">

                            <?php if ($isUnread): ?>

                                <form
                                    method="POST"
                                    action="<?= APP_URL ?>/provider/notifications/mark-read"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $escape($csrfToken) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="notification_id"
                                        value="<?= $notificationId ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="provider-notification-action"
                                        title="Mark as read"
                                    >
                                        <i class="bi bi-check2"></i>
                                        <span>Mark as read</span>
                                    </button>
                                </form>

                            <?php endif; ?>

                            <form
                                method="POST"
                                action="<?= APP_URL ?>/provider/notifications/delete"
                                onsubmit="return confirm('Are you sure you want to delete this notification?');"
                            >
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= $escape($csrfToken) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="notification_id"
                                    value="<?= $notificationId ?>"
                                >

                                <button
                                    type="submit"
                                    class="provider-notification-action delete"
                                    title="Delete notification"
                                >
                                    <i class="bi bi-trash"></i>
                                    <span>Delete</span>
                                </button>
                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="provider-empty-state">
                <span><i class="bi bi-bell-slash"></i></span>
                <h3>You're all caught up</h3>
                <p>New booking requests and account updates will appear here.</p>
            </div>

        <?php endif; ?>

    </section>

</div>

<?php require APP_ROOT . '/app/views/provider/layouts/footer.php'; ?>
