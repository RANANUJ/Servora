
        </section>
    </main>
</div>

<!-- Shared provider logout confirmation -->
<div class="modal fade" id="providerLogoutModal" tabindex="-1"
     aria-labelledby="providerLogoutTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content provider-logout-modal">
            <div class="logout-modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>

            <h5 id="providerLogoutTitle">Log out of Servora?</h5>
            <p>Are you sure you want to log out of your provider account?</p>

            <div class="logout-modal-actions">
                <button type="button" class="btn-stay-logged" data-bs-dismiss="modal">
                    Stay logged in
                </button>

                <a href="<?= APP_URL ?>/logout" class="btn-confirm-logout">
                    Yes, log out
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/provider-dashboard.js"></script>

</body>
</html>
