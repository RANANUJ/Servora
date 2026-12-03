<?php

// Prepare customer data safely.
$user = $user ?? [];
$bookings = $bookings ?? [];
$reviews = $reviews ?? [];
$notifications = $notifications ?? [];
$unreadNotifications = (int) ($unreadNotifications ?? 0);

$customerName = trim($user['name'] ?? 'Customer');
$customerEmail = $user['email'] ?? '';
$customerPhone = $user['phone'] ?? '';
$customerInitial = strtoupper(substr($customerName, 0, 1));
$profileImage = !empty($user['profile_image'])
    ? APP_URL . '/' . ltrim($user['profile_image'], '/')
    : null;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

// Calculate dashboard figures using the bookings already loaded by the controller.
$totalBookings = count($bookings);
$pendingBookings = 0;
$completedBookings = 0;
$activeBookings = 0;
$upcomingBookings = [];
$reviewedBookingIds = [];

foreach ($reviews as $review) {
    if (isset($review['booking_id'])) {
        $reviewedBookingIds[(int) $review['booking_id']] = true;
    }
}

$pendingReviewBookings = [];

foreach ($bookings as $booking) {
    $status = strtolower($booking['status'] ?? '');

    if ($status === 'pending') {
        $pendingBookings++;
    }

    if ($status === 'completed') {
        $completedBookings++;

        if (!isset($reviewedBookingIds[(int) ($booking['id'] ?? 0)])) {
            $pendingReviewBookings[] = $booking;
        }
    }

    if (in_array($status, ['pending', 'accepted', 'in_progress'], true)) {
        $activeBookings++;

        $bookingDate = $booking['booking_date'] ?? '';
        if ($bookingDate !== '' && $bookingDate >= date('Y-m-d')) {
            $upcomingBookings[] = $booking;
        }
    }
}

usort($upcomingBookings, function ($a, $b) {
    $aDate = ($a['booking_date'] ?? '') . ' ' . ($a['booking_time'] ?? '');
    $bDate = ($b['booking_date'] ?? '') . ' ' . ($b['booking_time'] ?? '');
    return strcmp($aDate, $bDate);
});

$recentBookings = array_slice($bookings, 0, 4);
$nextBooking = $upcomingBookings[0] ?? null;

function customerDashboardStatusClass($status)
{
    $status = strtolower((string) $status);
    $classes = [
        'pending' => 'pending',
        'accepted' => 'accepted',
        'in_progress' => 'progress',
        'completed' => 'completed',
        'rejected' => 'rejected',
        'cancelled' => 'cancelled'
    ];

    return $classes[$status] ?? 'pending';
}

$activePage = 'overview';
$pageTitle = 'Overview';
include APP_ROOT . '/app/views/dashboard/_shell-start.php';
?>
            <section class="customer-welcome-row">
                <div>
                    <span class="customer-page-kicker">YOUR SERVORA SPACE</span>
                    <h1>Good day, <?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?> <span class="welcome-wave">✦</span></h1>
                    <p>Here's an overview of your bookings and activity.</p>
                </div>
                <a href="<?= APP_URL ?>/services" class="customer-primary-button">
                    <i class="bi bi-plus-lg"></i> Book a service
                </a>
            </section>

            <section class="customer-stat-grid" aria-label="Booking statistics">
                <article class="customer-stat-card">
                    <div class="customer-stat-icon stat-red"><i class="bi bi-calendar2-check"></i></div>
                    <div class="customer-stat-label">Total bookings</div>
                    <div class="customer-stat-value"><?= $totalBookings ?></div>
                    <div class="customer-stat-foot">All your service requests</div>
                </article>
                <article class="customer-stat-card">
                    <div class="customer-stat-icon stat-coral"><i class="bi bi-hourglass-split"></i></div>
                    <div class="customer-stat-label">Pending requests</div>
                    <div class="customer-stat-value"><?= $pendingBookings ?></div>
                    <div class="customer-stat-foot">Waiting for provider response</div>
                </article>
                <article class="customer-stat-card">
                    <div class="customer-stat-icon stat-navy"><i class="bi bi-check2-circle"></i></div>
                    <div class="customer-stat-label">Completed services</div>
                    <div class="customer-stat-value"><?= $completedBookings ?></div>
                    <div class="customer-stat-foot">Successfully completed</div>
                </article>
                <article class="customer-stat-card">
                    <div class="customer-stat-icon stat-soft"><i class="bi bi-star"></i></div>
                    <div class="customer-stat-label">Reviews shared</div>
                    <div class="customer-stat-value"><?= count($reviews) ?></div>
                    <div class="customer-stat-foot">Your feedback matters</div>
                </article>
            </section>

            <section class="customer-highlight-grid">
                <article class="customer-next-booking-card">
                    <div class="customer-next-booking-copy">
                        <span class="customer-card-kicker">UP NEXT</span>
                        <?php if ($nextBooking): ?>
                            <h2>Your next service is on the calendar.</h2>
                            <p><?= htmlspecialchars($nextBooking['service_title'] ?? 'Booked service', ENT_QUOTES, 'UTF-8') ?> with <?= htmlspecialchars($nextBooking['business_name'] ?: ($nextBooking['provider_name'] ?? 'your service provider'), ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="customer-next-booking-meta">
                                <span><i class="bi bi-calendar3"></i><?= !empty($nextBooking['booking_date']) ? date('d M Y', strtotime($nextBooking['booking_date'])) : 'Date pending' ?></span>
                                <span><i class="bi bi-clock"></i><?= !empty($nextBooking['booking_time']) ? date('h:i A', strtotime($nextBooking['booking_time'])) : 'Time pending' ?></span>
                            </div>
                            <a href="<?= APP_URL ?>/booking/details?number=<?= urlencode($nextBooking['booking_number']) ?>" class="customer-light-link">View booking details <i class="bi bi-arrow-right"></i></a>
                        <?php else: ?>
                            <h2>Make room for a little more ease.</h2>
                            <p>You don't have an upcoming appointment. Find a trusted professional for your next task.</p>
                            <a href="<?= APP_URL ?>/services" class="customer-light-link">Explore services <i class="bi bi-arrow-right"></i></a>
                        <?php endif; ?>
                    </div>
                    <div class="customer-next-booking-art"><i class="bi bi-calendar-heart"></i><span></span><b></b></div>
                </article>

                <article class="customer-review-prompt">
                    <div class="customer-review-prompt-icon"><i class="bi bi-chat-square-heart"></i></div>
                    <span class="customer-card-kicker">YOUR FEEDBACK</span>
                    <h2><?= count($pendingReviewBookings) > 0 ? 'Share your experience' : 'Your voice makes a difference' ?></h2>
                    <p>
                        <?php if (count($pendingReviewBookings) > 0): ?>
                            You have <?= count($pendingReviewBookings) ?> completed <?= count($pendingReviewBookings) === 1 ? 'service' : 'services' ?> waiting for your review.
                        <?php else: ?>
                            Reviews help other customers choose the right professional. Thank you for being part of Servora.
                        <?php endif; ?>
                    </p>
                    <a href="<?= APP_URL ?>/dashboard/my-reviews" class="customer-text-link">Go to my reviews <i class="bi bi-arrow-right"></i></a>
                </article>
            </section>

            <section class="customer-lower-grid">
                <article class="customer-panel customer-bookings-panel">
                    <div class="customer-panel-heading">
                        <div><span class="customer-panel-kicker">YOUR ACTIVITY</span><h2>Recent bookings</h2></div>
                        <a href="<?= APP_URL ?>/dashboard/bookings">View all <i class="bi bi-arrow-right"></i></a>
                    </div>

                    <?php if (!empty($recentBookings)): ?>
                        <div class="customer-booking-list">
                            <?php foreach ($recentBookings as $booking): ?>
                                <?php
                                $bookingStatus = strtolower($booking['status'] ?? 'pending');
                                $serviceTitle = $booking['service_title'] ?? 'Service';
                                $providerName = $booking['business_name'] ?: ($booking['provider_name'] ?? 'Service provider');
                                ?>
                                <a class="customer-booking-row customer-booking-row-link" href="<?= APP_URL ?>/booking/details?number=<?= urlencode($booking['booking_number'] ?? '') ?>" aria-label="Open booking <?= htmlspecialchars($booking['booking_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="customer-booking-service-icon"><i class="bi bi-tools"></i></div>
                                    <div class="customer-booking-info">
                                        <strong><?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?></strong>
                                        <span><?= htmlspecialchars($providerName, ENT_QUOTES, 'UTF-8') ?></span>
                                        <small><?= !empty($booking['booking_date']) ? date('d M Y', strtotime($booking['booking_date'])) : 'Date not set' ?> · <?= htmlspecialchars($booking['booking_number'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                    <div class="customer-booking-row-end">
                                        <span class="customer-status-pill <?= customerDashboardStatusClass($bookingStatus) ?>"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $bookingStatus)), ENT_QUOTES, 'UTF-8') ?></span>
                                        <i class="bi bi-chevron-right customer-booking-chevron"></i>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="customer-empty-state">
                            <span><i class="bi bi-calendar2-plus"></i></span>
                            <strong>No bookings yet</strong>
                            <p>Your bookings will appear here when you request a service.</p>
                            <a href="<?= APP_URL ?>/services" class="customer-outline-button">Explore services</a>
                        </div>
                    <?php endif; ?>
                </article>

                <article class="customer-panel customer-notifications-panel">
                    <div class="customer-panel-heading">
                        <div><span class="customer-panel-kicker">STAY IN THE LOOP</span><h2>Recent notifications</h2></div>
                        <a href="<?= APP_URL ?>/dashboard/notifications">See all <i class="bi bi-arrow-right"></i></a>
                    </div>

                    <?php if (!empty($notifications)): ?>
                        <div class="customer-notification-list">
                            <?php foreach (array_slice($notifications, 0, 4) as $notification): ?>
                                <div class="customer-notification-row <?= empty($notification['is_read']) ? 'is-unread' : '' ?>">
                                    <span class="customer-notification-icon"><i class="bi bi-bell"></i></span>
                                    <div>
                                        <strong><?= htmlspecialchars($notification['title'] ?? 'Notification', ENT_QUOTES, 'UTF-8') ?></strong>
                                        <p><?= htmlspecialchars($notification['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                        <small><?= !empty($notification['created_at']) ? date('d M, h:i A', strtotime($notification['created_at'])) : '' ?></small>
                                    </div>
                                    <?php if (empty($notification['is_read'])): ?><i class="customer-unread-dot"></i><?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="customer-empty-notifications">
                            <i class="bi bi-bell-slash"></i>
                            <strong>You're all caught up</strong>
                            <p>New booking updates and account notifications will appear here.</p>
                        </div>
                    <?php endif; ?>
                </article>
            </section>

            <section class="customer-profile-strip" id="customer-profile">
                <div class="customer-profile-avatar">
                    <?php if ($profileImage): ?>
                        <img src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8') ?>" alt="Profile photo">
                    <?php else: ?>
                        <?= htmlspecialchars($customerInitial, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </div>
                <div class="customer-profile-copy">
                    <span class="customer-panel-kicker">ACCOUNT PROFILE</span>
                    <h2><?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($customerEmail, ENT_QUOTES, 'UTF-8') ?><?= $customerPhone !== '' ? ' · ' . htmlspecialchars($customerPhone, ENT_QUOTES, 'UTF-8') : '' ?></p>
                </div>
                <div class="customer-profile-actions">
                    <label class="customer-outline-button" for="customerProfilePhotoInput">
                        <i class="bi bi-camera"></i> Change photo
                    </label>
                    <input type="file" id="customerProfilePhotoInput" accept="image/jpeg,image/png,image/webp" hidden>
                    <button type="button" class="customer-outline-button" data-bs-toggle="modal" data-bs-target="#editCustomerProfileModal">
                        <i class="bi bi-pencil"></i> Edit profile
                    </button>
                </div>
                <div id="customerPhotoMessage" class="customer-form-feedback" role="status" aria-live="polite"></div>
            </section>


<!-- Edit profile modal: uses the existing profile update endpoint. -->
<div class="modal fade" id="editCustomerProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content customer-profile-modal">
            <div class="modal-header">
                <div><span class="customer-panel-kicker">ACCOUNT DETAILS</span><h2 class="modal-title">Edit your profile</h2></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="customerProfileMessage" class="customer-form-feedback" role="alert" aria-live="polite"></div>
                <form id="customerProfileForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <label class="form-label" for="customerEditName">Full name</label>
                    <input class="form-control" type="text" id="customerEditName" name="name" maxlength="100" value="<?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?>" required>
                    <label class="form-label mt-3" for="customerEditEmail">Email address</label>
                    <input class="form-control" type="email" id="customerEditEmail" name="email" maxlength="255" value="<?= htmlspecialchars($customerEmail, ENT_QUOTES, 'UTF-8') ?>" required>
                    <label class="form-label mt-3" for="customerEditPhone">Phone number</label>
                    <input class="form-control" type="tel" id="customerEditPhone" name="phone" maxlength="20" value="<?= htmlspecialchars($customerPhone, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="customer-modal-actions">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="customer-primary-button" id="customerProfileSave">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoInput = document.getElementById('customerProfilePhotoInput');
    if (photoInput) {
        photoInput.addEventListener('change', async function () {
            const file = this.files[0];
            if (!file) return;

            const message = document.getElementById('customerPhotoMessage');
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                message.textContent = 'Choose a JPG, PNG or WebP image.';
                message.className = 'customer-form-feedback is-error';
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                message.textContent = 'The image must not exceed 2 MB.';
                message.className = 'customer-form-feedback is-error';
                this.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('profile_image', file);
            formData.append('csrf_token', '<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>');

            message.textContent = 'Uploading photo...';
            message.className = 'customer-form-feedback';

            try {
                const response = await fetch('<?= APP_URL ?>/dashboard/profile/upload-image', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                });
                const result = await response.json();
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Unable to upload your photo.');
                }

                const avatar = document.querySelector('.customer-profile-avatar');
                const topbarAvatar = document.querySelector('.customer-topbar-user > img, .customer-topbar-user > span');

                if (avatar) {
                    avatar.innerHTML = '<img src="' + result.image + '?t=' + Date.now() + '" alt="Profile photo">';
                }
                if (topbarAvatar) {
                    const image = document.createElement('img');
                    image.src = result.image + '?t=' + Date.now();
                    image.alt = 'Profile photo';
                    topbarAvatar.replaceWith(image);
                }

                message.textContent = result.message;
                message.className = 'customer-form-feedback is-success';
            } catch (error) {
                message.textContent = error.message;
                message.className = 'customer-form-feedback is-error';
            } finally {
                this.value = '';
            }
        });
    }

    const profileForm = document.getElementById('customerProfileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            const button = document.getElementById('customerProfileSave');
            const message = document.getElementById('customerProfileMessage');
            const originalText = button.textContent;

            button.disabled = true;
            button.textContent = 'Saving...';
            message.className = 'customer-form-feedback';
            message.style.display = 'none';

            try {
                const response = await fetch('<?= APP_URL ?>/dashboard/profile/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json'
                    },
                    body: new URLSearchParams(new FormData(profileForm))
                });

                const result = await response.json();
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Unable to update your profile.');
                }

                message.textContent = result.message;
                message.classList.add('is-success');
                message.style.display = 'block';

                document.querySelectorAll('.customer-topbar-user strong, .customer-profile-copy h2').forEach(el => {
                    el.textContent = result.user.name;
                });
                document.querySelectorAll('.customer-profile-copy p').forEach(el => {
                    el.textContent = result.user.email + (result.user.phone ? ' · ' + result.user.phone : '');
                });
                document.querySelectorAll('.customer-profile-avatar').forEach(el => {
                    if (!el.querySelector('img')) el.textContent = result.user.name.charAt(0).toUpperCase();
                });

                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editCustomerProfileModal'));
                    if (modal) modal.hide();
                    message.style.display = 'none';
                }, 900);
            } catch (error) {
                message.textContent = error.message;
                message.classList.add('is-error');
                message.style.display = 'block';
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    }
});
</script>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
