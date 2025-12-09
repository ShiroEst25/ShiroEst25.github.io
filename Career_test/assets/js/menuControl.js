// assets/js/menuControl.js
document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.getElementById("main-navbar");
    const slidingMenu = document.getElementById("slidingMenu");
    const menuToggle = document.getElementById("menuToggle");

    // Function: Handle scroll styling
    function updateScrolledState() {
        const isScrolled = window.scrollY > 50;

        // Apply scroll style to navbar
        if (navbar) {
            navbar.classList.toggle("scrolled", isScrolled);
        }

        // Apply scroll style to menu if it's open
        if (slidingMenu) {
            if (isScrolled && slidingMenu.classList.contains("active")) {
                slidingMenu.classList.add("scrolled");
            } else if (!slidingMenu.classList.contains("active")) {
                slidingMenu.classList.remove("scrolled");
            }
        }
    }

    // Scroll listener
    window.addEventListener("scroll", updateScrolledState);

    // Toggle menu
    if (menuToggle && slidingMenu) {
        menuToggle.addEventListener("click", function (e) {
            e.stopPropagation(); // Prevent closing from document listener
            slidingMenu.classList.toggle("active");
            menuToggle.classList.toggle("active");
            updateScrolledState();
        });

        // Close menu if click outside
        document.addEventListener("click", function (event) {
            if (
                !slidingMenu.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                slidingMenu.classList.remove("active");
                menuToggle.classList.remove("active");
                updateScrolledState();
            }
        });
    }
});
