document.addEventListener("DOMContentLoaded", () => {

    const revealElements = document.querySelectorAll(".reveal-up");

    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {
                entry.target.classList.add("active");
            }

        });

    }, {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    });

    revealElements.forEach((element) => {
        observer.observe(element);
    });

    // Handle refresh when elements are already visible
    function checkVisibleOnLoad() {

        revealElements.forEach((element) => {

            const rect = element.getBoundingClientRect();

            if (
                rect.top < window.innerHeight - 100 &&
                rect.bottom > 0
            ) {
                element.classList.add("active");
            }

        });

    }

    checkVisibleOnLoad();

});