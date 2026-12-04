
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.querySelector('.provider-sidebar');
    const toggleButton = document.getElementById('providerSidebarToggle');

    if (!sidebar || !toggleButton) {
        return;
    }

    // Create a backdrop for mobile sidebar
    const backdrop = document.createElement('div');

    backdrop.className = 'provider-sidebar-backdrop';

    document.body.appendChild(backdrop);

    // Open and close sidebar
    toggleButton.addEventListener('click', function () {

        sidebar.classList.toggle('show');
        backdrop.classList.toggle('show');

    });

    // Close sidebar when backdrop is clicked
    backdrop.addEventListener('click', function () {

        sidebar.classList.remove('show');
        backdrop.classList.remove('show');

    });

    // Close sidebar after clicking a navigation link on mobile
    const navigationLinks = sidebar.querySelectorAll('.provider-nav-link');

    navigationLinks.forEach(function (link) {

        link.addEventListener('click', function () {

            sidebar.classList.remove('show');
            backdrop.classList.remove('show');

        });

    });

    // Close sidebar when screen becomes desktop size
    window.addEventListener('resize', function () {

        if (window.innerWidth > 900) {

            sidebar.classList.remove('show');
            backdrop.classList.remove('show');

        }

    });

});
