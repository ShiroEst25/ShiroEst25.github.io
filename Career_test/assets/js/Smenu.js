// assets/js/Smenu.js
document.addEventListener("DOMContentLoaded", function () {
    const slidingMenu = document.getElementById("slidingMenu");
    const menuToggle = document.getElementById("menuToggle");

    // Toggle sliding menu
    menuToggle.addEventListener("click", function () {
        slidingMenu.classList.toggle("active");
        menuToggle.classList.toggle("active");
    });

    // Close menu when clicking outside
    document.addEventListener("click", function (event) {
        if (
            !slidingMenu.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            slidingMenu.classList.remove("active");
            menuToggle.classList.remove("active");
        }
    });
});
