// =========================
// NAVBAR SCROLL EFFECT
// =========================

window.addEventListener("scroll", () => {

    const navbar = document.querySelector(".dfs-navbar");

    if(window.scrollY > 40){

        navbar.classList.add("scrolled");

    }else{

        navbar.classList.remove("scrolled");

    }

});


// =========================
// AUTO CLOSE MOBILE MENU
// =========================

const mobileLinks = document.querySelectorAll(
    ".mobile-menu a"
);

const offcanvasElement =
    document.getElementById("mobileMenu");

mobileLinks.forEach(link => {

    link.addEventListener("click", () => {

        const offcanvas =
            bootstrap.Offcanvas.getInstance(
                offcanvasElement
            );

        if(offcanvas){

            offcanvas.hide();

        }

    });

});


// =========================
// DROPDOWN HOVER DESKTOP
// =========================

const dropdowns = document.querySelectorAll(
    ".dropdown"
);

dropdowns.forEach(dropdown => {

    dropdown.addEventListener("mouseenter", () => {

        if(window.innerWidth >= 1200){

            const menu =
                dropdown.querySelector(".dropdown-menu");

            menu.classList.add("show");

        }

    });

    dropdown.addEventListener("mouseleave", () => {

        if(window.innerWidth >= 1200){

            const menu =
                dropdown.querySelector(".dropdown-menu");

            menu.classList.remove("show");

        }

    });

});

// =========================
// MOBILE SERVICES DROPDOWN
// =========================

const mobileDropdowns = document.querySelectorAll(
    ".mobile-dropdown"
);

mobileDropdowns.forEach(dropdown => {

    const button =
        dropdown.querySelector(
            ".mobile-dropdown-btn"
        );

    button.addEventListener("click", () => {

        dropdown.classList.toggle("active");

    });

});