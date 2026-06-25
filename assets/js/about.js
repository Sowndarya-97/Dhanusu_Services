//section 1
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(".who-content, .who-image");

    // initial state
    elements.forEach(el => {

        if (el.classList.contains("who-content")) {
            el.classList.add("from-left");
        }

        if (el.classList.contains("who-image")) {
            el.classList.add("from-right");
        }

    });

    function revealOnScroll() {

        const triggerBottom = window.innerHeight * 0.85;

        elements.forEach(el => {

            const boxTop = el.getBoundingClientRect().top;

            if (boxTop < triggerBottom) {
                el.classList.add("show");
            }

        });

    }

    // run on load
    revealOnScroll();

    // run on scroll
    window.addEventListener("scroll", revealOnScroll);

});


// section 2
document.addEventListener("DOMContentLoaded", function () {

    const vmCards = document.querySelectorAll(".vm-card");

    // initial direction setup
    vmCards.forEach((card, index) => {

        if (index === 0) {
            card.classList.add("from-left");   // Vision
        } else {
            card.classList.add("from-right");  // Mission
        }

    });

    function revealVM() {

        const triggerBottom = window.innerHeight * 0.85;

        vmCards.forEach(card => {

            const cardTop = card.getBoundingClientRect().top;

            if (cardTop < triggerBottom) {
                card.classList.add("show");
            }

        });

    }

    // on load
    revealVM();

    // on scroll
    window.addEventListener("scroll", revealVM);

});

// section 3
document.addEventListener("DOMContentLoaded", function () {

    const left = document.querySelector(".why-left");
    const right = document.querySelector(".why-right");

    // initial state
    left.classList.add("from-left");
    right.classList.add("from-right");

    function revealWhy() {

        const trigger = window.innerHeight * 0.85;

        if (left.getBoundingClientRect().top < trigger) {
            left.classList.add("show");
        }

        if (right.getBoundingClientRect().top < trigger) {
            right.classList.add("show");
        }

    }

    revealWhy();
    window.addEventListener("scroll", revealWhy);

});


//section 4
document.addEventListener("DOMContentLoaded", function () {

    const sectionTitle = document.querySelector(".section-title");
    const cards = document.querySelectorAll(".value-card");
    const cta = document.querySelector(".trust-cta");

    function revealValues() {

        const trigger = window.innerHeight * 0.85;

        // title
        if (sectionTitle.getBoundingClientRect().top < trigger) {
            sectionTitle.classList.add("show");
        }

        // cards
        cards.forEach(card => {
            if (card.getBoundingClientRect().top < trigger) {
                card.classList.add("show");
            }
        });

        // CTA
        if (cta.getBoundingClientRect().top < trigger) {
            cta.classList.add("show");
        }

    }

    // run on load
    revealValues();

    // run on scroll
    window.addEventListener("scroll", revealValues);

});


