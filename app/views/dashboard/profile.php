
<?php

$user = $user ?? [];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$name = (string) ($user['name'] ?? '');
$email = (string) ($user['email'] ?? '');
$phone = (string) ($user['phone'] ?? '');

$serviceAddress = (string) ($user['service_address'] ?? '');
$serviceCity = (string) ($user['service_city'] ?? '');
$servicePincode = (string) ($user['service_pincode'] ?? '');

$profileImage = !empty($user['profile_image'])
    ? APP_URL . '/' . ltrim($user['profile_image'], '/')
    : '';

$initial = strtoupper(substr(trim($name) ?: 'C', 0, 1));

$activePage = 'profile';
$pageTitle = 'My Profile';

include APP_ROOT . '/app/views/dashboard/_shell-start.php';

?>

<section class="customer-page-heading-row">

    <div>
        <span class="customer-page-kicker">YOUR ACCOUNT</span>

        <h1>My Profile</h1>

        <p>
            Manage your personal details, profile photo and default service address.
        </p>
    </div>

    <span class="customer-profile-status">
        <i class="bi bi-shield-check"></i> Account active
    </span>

</section>

<div class="customer-profile-layout">

    <section class="customer-page-panel customer-profile-card">

        <div class="customer-panel-heading">
            <div>
                <h2>Profile photo</h2>

                <p>
                    Choose a clear photo so your account is easy to recognise.
                </p>
            </div>
        </div>

        <div class="customer-profile-photo-area">

            <div class="customer-profile-large-avatar" id="profileAvatarPreview">

                <?php if ($profileImage): ?>

                    <img
                        src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Your profile photo"
                    >

                <?php else: ?>

                    <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>

                <?php endif; ?>

            </div>

            <div class="customer-profile-photo-copy">

                <strong>
                    <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                </strong>

                <span>
                    <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
                </span>

                <small>JPG, PNG or WebP · Maximum 2 MB</small>

            </div>

            <form id="profileImageForm" enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <input
                    type="file"
                    name="profile_image"
                    id="profileImageInput"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >

                <button
                    type="button"
                    class="customer-outline-button"
                    id="chooseProfileImage"
                >
                    <i class="bi bi-camera"></i> Change photo
                </button>

            </form>

        </div>

        <div
            class="customer-form-feedback"
            id="profileImageFeedback"
            role="status"
        ></div>

    </section>

    <section class="customer-page-panel customer-profile-card">

        <div class="customer-panel-heading">
            <div>
                <h2>Personal information</h2>

                <p>
                    Keep your contact details up to date for booking updates.
                </p>
            </div>
        </div>

        <form id="customerProfileForm" class="customer-account-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="customer-form-grid">

                <div class="customer-field">

                    <label for="profileName">Full name</label>

                    <input
                        id="profileName"
                        name="name"
                        type="text"
                        maxlength="120"
                        value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >

                </div>

                <div class="customer-field">

                    <label for="profileEmail">Email address</label>

                    <input
                        id="profileEmail"
                        name="email"
                        type="email"
                        maxlength="190"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >

                    <small>
                        Booking confirmations and account updates are sent here.
                    </small>

                </div>

                <div class="customer-field">

                    <label for="profilePhone">Phone number</label>

                    <input
                        id="profilePhone"
                        name="phone"
                        type="tel"
                        maxlength="20"
                        value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Add your phone number"
                    >

                    <small>
                        Used if a professional needs to contact you about a booking.
                    </small>

                </div>

                <div class="customer-field customer-field-full">

                    <label for="serviceAddress">Default service address</label>

                    <textarea
                        id="serviceAddress"
                        name="service_address"
                        rows="2"
                        maxlength="5000"
                        placeholder="House/flat, street, area"
                    ><?= htmlspecialchars($serviceAddress, ENT_QUOTES, 'UTF-8') ?></textarea>

                    <small>
                        This address will be filled in automatically when you book a service.
                        You can still change it for an individual booking.
                    </small>

                </div>

                <div class="customer-field">

                    <label for="serviceCity">Service city</label>

                    <input
                        id="serviceCity"
                        name="service_city"
                        type="text"
                        maxlength="100"
                        value="<?= htmlspecialchars($serviceCity, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Enter your city"
                    >

                </div>

                <div class="customer-field">

                    <label for="servicePincode">Service pincode</label>

                    <input
                        id="servicePincode"
                        name="service_pincode"
                        type="text"
                        inputmode="numeric"
                        maxlength="10"
                        value="<?= htmlspecialchars($servicePincode, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Enter pincode"
                    >

                </div>

                <div class="customer-field">

                    <label>Account type</label>

                    <div class="customer-readonly-field">

                        <i class="bi bi-person-check"></i>

                        <?= ($user['role'] ?? 'customer') === 'provider'
                            ? 'Provider account · Customer access enabled'
                            : 'Customer account' ?>

                    </div>

                    <small>
                        Your account type is managed by Servora.
                    </small>

                </div>

            </div>

            <div class="customer-form-footer">

                <span
                    class="customer-form-feedback"
                    id="profileSaveFeedback"
                    role="status"
                ></span>

                <button
                    type="submit"
                    class="customer-primary-button"
                    id="saveProfileButton"
                >
                    <i class="bi bi-check2"></i> Save changes
                </button>

            </div>

        </form>

    </section>

    <section class="customer-profile-tip">

        <div class="customer-tip-icon">
            <i class="bi bi-info-circle"></i>
        </div>

        <div>

            <strong>Need to update a service address?</strong>

            <p>
                Your saved service address is used as the default on future bookings.
                You can change it whenever you book.
            </p>

            <a href="<?= APP_URL ?>/services">
                Explore services <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('profileImageInput');
    const imageForm = document.getElementById('profileImageForm');
    const imageFeedback = document.getElementById('profileImageFeedback');

    document.getElementById('chooseProfileImage').addEventListener('click', () => {
        imageInput.click();
    });

    imageInput.addEventListener('change', async function () {

        if (!imageInput.files.length) return;

        if (imageInput.files[0].size > 2 * 1024 * 1024) {

            imageFeedback.className = 'customer-form-feedback is-error';
            imageFeedback.textContent = 'Image size must not exceed 2 MB.';

            return;
        }

        const data = new FormData(imageForm);

        data.append('profile_image', imageInput.files[0]);

        imageFeedback.className = 'customer-form-feedback';
        imageFeedback.textContent = 'Uploading photo…';

        try {

            const response = await fetch(
                '<?= APP_URL ?>/dashboard/profile/upload-image',
                {
                    method: 'POST',
                    body: data,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to upload photo.');
            }

            document.getElementById('profileAvatarPreview').innerHTML =
                '<img alt="Your profile photo">';

            document.querySelector('#profileAvatarPreview img').src = result.image;

            imageFeedback.textContent = result.message;
            imageFeedback.classList.add('is-success');

            setTimeout(() => window.location.reload(), 700);

        } catch (error) {

            imageFeedback.textContent = error.message;
            imageFeedback.classList.add('is-error');
        }
    });

    const profileForm = document.getElementById('customerProfileForm');

    profileForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        const feedback = document.getElementById('profileSaveFeedback');
        const button = document.getElementById('saveProfileButton');

        button.disabled = true;

        feedback.className = 'customer-form-feedback';
        feedback.textContent = 'Saving…';

        try {

            const response = await fetch(
                '<?= APP_URL ?>/dashboard/profile/update',
                {
                    method: 'POST',
                    body: new FormData(profileForm),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to save your profile.');
            }

            feedback.textContent = result.message;
            feedback.classList.add('is-success');

            setTimeout(() => window.location.reload(), 700);

        } catch (error) {

            feedback.textContent = error.message;
            feedback.classList.add('is-error');

        } finally {

            button.disabled = false;
        }
    });

});
</script>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
