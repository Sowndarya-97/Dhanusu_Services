// =========================
// SCROLL REVEAL ANIMATION
// =========================

const revealElements = document.querySelectorAll(
    ".reveal-left, .reveal-right, .reveal-up"
);

// OBSERVER

const revealObserver = new IntersectionObserver((entries) => {

    entries.forEach(entry => {

        if(entry.isIntersecting){

            entry.target.classList.add("active");

        }

    });

},{
    threshold:0.15
});

// OBSERVE ELEMENTS

revealElements.forEach(el => {
    revealObserver.observe(el);
});