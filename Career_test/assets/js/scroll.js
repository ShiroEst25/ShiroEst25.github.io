// assets/js/scroll.js
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.getElementById('main-navbar');
    const slidingMenu = document.getElementById('slidingMenu');
    const menuToggle = document.getElementById('menuToggle');

    function updateScrolledState() {
        const isScrolled = window.scrollY > 50;

        // Navbar scroll effect
        navbar.classList.toggle('scrolled', isScrolled);

        // Sliding menu scroll effect
        if (isScrolled && slidingMenu.classList.contains('active')) {
            slidingMenu.classList.add('scrolled');
        } else if (!slidingMenu.classList.contains('active')) {
            slidingMenu.classList.remove('scrolled');
        }
    }

    // Scroll listener
    window.addEventListener('scroll', updateScrolledState);

    // Menu toggle click
    menuToggle.addEventListener('click', function () {
        slidingMenu.classList.toggle('active');
        updateScrolledState();
    });
});
