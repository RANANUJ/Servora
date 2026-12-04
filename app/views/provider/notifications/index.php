
<?php
$escape = function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$notifications = $notifications ?? [];
$unreadCount = (int) ($unreadCount ?? 0);

$activePage = 'notifications';
$pageTitle = 'Notifications';

require APP_ROOT . '/app/views/provider/layouts/header.php';
?>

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
                    <article class="provider-notification-item <?= empty($notification['is_read']) ? 'unread' : '' ?>">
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
                                <strong><?= $escape($notification['title'] ?? 'Notification') ?></strong>
                                <?php if (empty($notification['is_read'])): ?>
                                    <span class="provider-unread-label">NEW</span>
                                <?php endif; ?>
                            </div>

                            <p><?= $escape($notification['message'] ?? '') ?></p>

                            <small>
                                <?= !empty($notification['created_at'])
                                    ? date('d M Y, h:i A', strtotime($notification['created_at']))
                                    : '' ?>
                            </small>
                        </div>

                        <?php if (!empty($notification['related_booking_id'])): ?>
                            <a class="provider-notification-open"
                               href="<?= APP_URL ?>/provider/bookings/details?id=<?= (int) $notification['related_booking_id'] ?>"
                               aria-label="View related booking">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        <?php endif; ?>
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
