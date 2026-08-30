document.addEventListener("DOMContentLoaded", function () {

    const home = document.getElementById("home-section");
    const courses = document.getElementById("courses-section");
    const footer = document.getElementById("footer-section");

    const navHome = document.getElementById("nav-home");
    const navCourses = document.getElementById("nav-courses");
    const navAbout = document.getElementById("nav-about");

    // ---------------- HOME ----------------
    if (navHome && home) {
        navHome.addEventListener("click", function (e) {
            e.preventDefault();
            home.scrollIntoView({ behavior: "smooth" });
        });
    }

    // ---------------- COURSES ----------------
    if (navCourses && courses) {
        navCourses.addEventListener("click", function (e) {
            e.preventDefault();
            courses.scrollIntoView({ behavior: "smooth" });
        });
    }

    // ---------------- ABOUT / FOOTER ----------------
    if (navAbout && footer) {
        navAbout.addEventListener("click", function (e) {
            e.preventDefault();
            footer.scrollIntoView({ behavior: "smooth" });
        });
    }

});