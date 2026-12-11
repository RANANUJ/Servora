
<?php
/*
|--------------------------------------------------------------------------
| PROVIDER WORKSPACE FOOTER
|--------------------------------------------------------------------------
| This footer is used only by provider dashboard pages.
| Do not add provider-route detection or include the public footer here.
*/
?>

</section>
<!-- End provider-content -->

</main>
<!-- End provider-main -->

</div>
<!-- End provider-app -->


<!-- PROVIDER LOGOUT CONFIRMATION MODAL -->
<div
    class="modal fade"
    id="providerLogoutModal"
    tabindex="-1"
    aria-labelledby="providerLogoutModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5
                    class="modal-title"
                    id="providerLogoutModalLabel"
                >
                    Log out of Servora?
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <div class="modal-body">
                Are you sure you want to log out of your provider account?
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal"
                >
                    Stay logged in
                </button>

                <a
                    href="<?= APP_URL ?>/logout"
                    class="btn-confirm-logout"
                >
                    Yes, log out
                </a>

            </div>

        </div>
    </div>
</div>


<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- PROVIDER DASHBOARD JAVASCRIPT -->
<script src="<?= APP_URL ?>/assets/js/provider-dashboard.js"></script>

<!-- Bravos AI Chatbot Widget -->
<script src="https://api.bravos-ai.com/widget/wgt_AU1V37mZD4kKdhT32y0kNQ.js"></script>

</body>
</html>
