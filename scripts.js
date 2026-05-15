document.addEventListener("DOMContentLoaded", () => {

    // ================= MENU MOBILE =================

    const menuBtn = document.querySelector(".menu-btn");
    const navLinks = document.querySelector(".nav-links");

    if (menuBtn && navLinks) {

        menuBtn.addEventListener("click", () => {
            navLinks.classList.toggle("active");
        });

        document.querySelectorAll(".nav-links a").forEach(link => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("active");
            });
        });
    }

    // ================= THEME TOGGLE (FIXÉ) =================

    const themeBtn = document.querySelector(".theme-toggle");
    const body = document.body;

    if (themeBtn) {

        // charger thème sauvegardé
        const savedTheme = localStorage.getItem("theme");

        if (savedTheme === "light") {
            body.classList.add("light-mode");
            themeBtn.innerHTML = "🌙";
        } else {
            themeBtn.innerHTML = "☀️";
        }

        themeBtn.addEventListener("click", () => {

            body.classList.toggle("light-mode");

            if (body.classList.contains("light-mode")) {
                localStorage.setItem("theme", "light");
                themeBtn.innerHTML = "🌙";
            } else {
                localStorage.setItem("theme", "dark");
                themeBtn.innerHTML = "☀️";
            }

        });
    }

    // ================= SMOOTH SCROLL =================

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {

        anchor.addEventListener("click", (e) => {

            e.preventDefault();

            const target = document.querySelector(anchor.getAttribute("href"));

            if (target) {
                target.scrollIntoView({ behavior: "smooth" });
            }

        });

    });

    // ================= NAVBAR SHADOW =================

    const navbar = document.querySelector(".navbar");

    if (navbar) {

        window.addEventListener("scroll", () => {

            if (window.scrollY > 50) {
                navbar.style.boxShadow = "0 10px 30px rgba(0,0,0,0.15)";
            } else {
                navbar.style.boxShadow = "none";
            }

        });

    }

});