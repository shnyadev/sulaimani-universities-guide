document.addEventListener('DOMContentLoaded', function () {

    if (window.lucide) {
        lucide.createIcons();
    }

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {

        menuToggle.addEventListener('click', function () {

            const isOpen = navLinks.classList.toggle('open');

            menuToggle.setAttribute('aria-expanded', isOpen);

        });

    }

});