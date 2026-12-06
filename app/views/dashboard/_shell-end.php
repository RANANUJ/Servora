
    </div>
    </main>
</div>


<!-- Customer logout confirmation modal -->
<div
    class="modal fade customer-logout-modal"
    id="customerLogoutModal"
    tabindex="-1"
    aria-labelledby="customerLogoutTitle"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered modal-sm">

        <div class="modal-content">

            <div class="customer-logout-modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>

            <h2 id="customerLogoutTitle">
                Log out of Servora?
            </h2>

            <p>
                Are you sure you want to log out of your account?
            </p>

            <div class="customer-logout-modal-actions">

                <button
                    type="button"
                    class="customer-outline-button"
                    data-bs-dismiss="modal"
                >
                    Stay logged in
                </button>

                <a
                    href="<?= APP_URL ?>/logout"
                    class="customer-primary-button"
                >
                    Yes, log out
                </a>

            </div>

        </div>

    </div>

</div>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<!-- Customer dashboard JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const sidebar = document.getElementById('customerSidebar');
        const menuToggle = document.getElementById('customerMenuToggle');

        const logoutModalElement = document.getElementById('customerLogoutModal');

        const logoutModal = logoutModalElement && window.bootstrap
            ? new bootstrap.Modal(logoutModalElement)
            : null;


        // Handle logout confirmation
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


        // Toggle customer sidebar
        if (menuToggle && sidebar) {

            menuToggle.addEventListener('click', function () {
                sidebar.classList.toggle('is-open');
            });

        }


        // Close sidebar when clicking outside it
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
